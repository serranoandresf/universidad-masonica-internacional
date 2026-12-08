#!/usr/bin/env python3
"""Read-only structural audit for a manual export from the legacy Academia PWA.

The report intentionally excludes state values, media payloads, names, and answers.
It never mutates the input file and does not turn historical local activity into
official grades.
"""
from __future__ import annotations

import argparse
import hashlib
import json
import re
import sys
from collections import Counter, defaultdict
from pathlib import Path
from typing import Any

APP_ID = "academia-ingles-v1"
UNIT_RE = re.compile(r"^#\s+Unidad\s+(\d+)\b", re.IGNORECASE | re.MULTILINE)
QUESTION_RE = re.compile(r"^\s*:::\s*q\b", re.IGNORECASE | re.MULTILINE)
AUDIO_RE = re.compile(r"^\s*:::\s*audio\b", re.IGNORECASE | re.MULTILINE)


class BackupError(ValueError):
    pass


def audit(data: Any, *, size_bytes: int, sha256: str, filename: str) -> dict[str, Any]:
    if not isinstance(data, dict):
        raise BackupError("El JSON raíz no es un objeto.")
    if data.get("app") != APP_ID:
        raise BackupError("El campo app no identifica una exportación de Academia reconocida.")

    packs = data.get("packs")
    state = data.get("estado")
    media = data.get("media")
    if not isinstance(packs, list):
        raise BackupError("El campo packs no es una lista.")
    if not isinstance(state, dict):
        raise BackupError("El campo estado no es un objeto.")
    if not isinstance(media, list):
        raise BackupError("El campo media no es una lista.")

    kinds: Counter[str] = Counter()
    courses: dict[str, dict[str, Any]] = defaultdict(
        lambda: {"packages": 0, "units": set(), "questions": 0, "audio_blocks": 0}
    )
    seen_keys: set[str] = set()
    duplicate_keys = 0
    unassigned_packs = 0
    malformed_packs = 0

    for pack in packs:
        if not isinstance(pack, dict):
            malformed_packs += 1
            continue
        key = pack.get("key")
        kind = pack.get("kind", "unknown")
        md = pack.get("md")
        if not isinstance(key, str) or not isinstance(md, str):
            malformed_packs += 1
            continue
        if key in seen_keys:
            duplicate_keys += 1
        seen_keys.add(key)
        kinds[str(kind)] += 1

        course_id = pack.get("curso")
        if not isinstance(course_id, str) or not course_id.strip():
            course_id = "(sin curso asignado)"
            unassigned_packs += 1
        record = courses[course_id]
        record["packages"] += 1
        record["units"].update(int(n) for n in UNIT_RE.findall(md))
        record["questions"] += len(QUESTION_RE.findall(md))
        record["audio_blocks"] += len(AUDIO_RE.findall(md))

    media_ids = set()
    malformed_media = 0
    duplicate_media_ids = 0
    for item in media:
        if not isinstance(item, list) or len(item) != 2 or not isinstance(item[0], str):
            malformed_media += 1
            continue
        if item[0] in media_ids:
            duplicate_media_ids += 1
        media_ids.add(item[0])

    course_summary = []
    for course_id in sorted(courses):
        record = courses[course_id]
        course_summary.append({
            "course_id": course_id,
            "packages": record["packages"],
            "unit_numbers": sorted(record["units"]),
            "question_blocks": record["questions"],
            "audio_blocks": record["audio_blocks"],
        })

    return {
        "status": "PASS" if not (malformed_packs or malformed_media) else "REVIEW",
        "file": filename,
        "bytes": size_bytes,
        "sha256": sha256,
        "app_id": APP_ID,
        "packages": len(packs),
        "packages_by_kind": dict(sorted(kinds.items())),
        "course_inventory": course_summary,
        "packages_without_course": unassigned_packs,
        "duplicate_package_keys": duplicate_keys,
        "malformed_packages": malformed_packs,
        "media_items": len(media),
        "duplicate_media_ids": duplicate_media_ids,
        "malformed_media_items": malformed_media,
        "state_top_level_field_count": len(state),
        "state_included": True,
        "media_payloads_printed": False,
        "state_values_printed": False,
        "grades_created": False,
        "notes": [
            "Este informe es estructural y no evalúa la calidad pedagógica del material.",
            "El respaldo original no se modifica.",
            "No se crean calificaciones ni finalizaciones oficiales.",
            "La distribución local por navegador/dispositivo debe verificarse por separado."
        ],
    }


def self_test() -> None:
    sample = {
        "app": APP_ID,
        "packs": [
            {"key": "UNIT:01", "kind": "unit", "id": 1, "curso": "ENG-A1",
             "md": "# Unidad 1\n:::q q1\nPregunta\n:::\n:::audio a1\nAudio\n:::"},
            {"key": "DOC:A1", "kind": "doc", "id": "A1", "curso": "ENG-A1",
             "md": "# DOCUMENTO A1\nGuía"},
        ],
        "estado": {"cursos": {}, "ajustes": {}},
        "media": [["ENG-A1::audio-01", "data:audio/test;base64,AA=="]],
    }
    result = audit(sample, size_bytes=0, sha256="0" * 64, filename="self-test.json")
    assert result["status"] == "PASS"
    assert result["packages"] == 2
    assert result["media_items"] == 1
    assert result["course_inventory"][0]["unit_numbers"] == [1]
    assert result["course_inventory"][0]["question_blocks"] == 1
    assert result["course_inventory"][0]["audio_blocks"] == 1
    print("PASS: legacy backup auditor self-test.")


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("backup", nargs="?", help="JSON exportado desde 'Exportar copia completa'.")
    parser.add_argument("--self-test", action="store_true", help="Ejecuta una prueba interna sin archivos personales.")
    args = parser.parse_args()

    if args.self_test:
        self_test()
        return 0
    if not args.backup:
        parser.error("indica el archivo JSON exportado o usa --self-test")

    path = Path(args.backup)
    try:
        raw = path.read_bytes()
        data = json.loads(raw.decode("utf-8-sig"))
        result = audit(
            data,
            size_bytes=len(raw),
            sha256=hashlib.sha256(raw).hexdigest(),
            filename=path.name,
        )
    except (OSError, UnicodeDecodeError, json.JSONDecodeError, BackupError) as exc:
        print(json.dumps({"status": "FAIL", "error": str(exc)}, ensure_ascii=False, indent=2))
        return 2

    print(json.dumps(result, ensure_ascii=False, indent=2))
    if result["malformed_packages"] or result["malformed_media_items"]:
        return 1
    return 0


if __name__ == "__main__":
    sys.exit(main())
