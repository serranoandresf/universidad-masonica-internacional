#!/usr/bin/env python3
"""Static validation for UMI's proposed Moodle category/course CSVs."""
from __future__ import annotations

import csv
from pathlib import Path

ROOT = Path(__file__).resolve().parent
CATEGORIES = ROOT / "UMI_Mapa_Categorias_Moodle_v1.csv"
COURSES = ROOT / "UMI_Moodle_Course_Upload_Shells_v1.csv"


def read_csv(path: Path) -> list[dict[str, str]]:
    with path.open("r", encoding="utf-8-sig", newline="") as handle:
        return list(csv.DictReader(handle))


def fail(message: str) -> None:
    raise SystemExit(f"FAIL: {message}")


def main() -> None:
    categories = read_csv(CATEGORIES)
    courses = read_csv(COURSES)

    category_paths = {row["category_path"].strip() for row in categories}
    category_ids = [row["idnumber"].strip() for row in categories]
    if len(categories) != 18:
        fail(f"expected 18 categories, found {len(categories)}")
    if len(category_paths) != len(categories):
        fail("category_path values are not unique")
    if len(set(category_ids)) != len(category_ids):
        fail("category idnumber values are not unique")

    for row in categories:
        parent = row["parent_path"].strip()
        if parent and parent not in category_paths:
            fail(f"missing parent category {parent!r} for {row['category_name']!r}")

    if len(courses) != 18:
        fail(f"expected 18 course shells, found {len(courses)}")

    shortnames = [row["shortname"].strip() for row in courses]
    idnumbers = [row["idnumber"].strip() for row in courses]
    if len(set(shortnames)) != len(shortnames):
        fail("duplicate course shortname")
    if len(set(idnumbers)) != len(idnumbers):
        fail("duplicate course idnumber")

    for row in courses:
        if row["visible"].strip() != "0":
            fail(f"course {row['shortname']} is not hidden")
        if row["enablecompletion"].strip() != "1":
            fail(f"completion tracking is not enabled for {row['shortname']}")
        category = row["category_path"].strip()
        if category not in category_paths:
            fail(f"missing category_path {category!r} for {row['shortname']}")

    english = [row for row in courses if row["shortname"].startswith("UMI-ENG-")]
    if len(english) != 6:
        fail(f"expected six English level courses, found {len(english)}")

    print("PASS: 18 unique categories; all parent paths resolve.")
    print("PASS: 18 unique hidden course shells; all category paths resolve.")
    print("PASS: completion tracking enabled; six English levels present.")


if __name__ == "__main__":
    main()
