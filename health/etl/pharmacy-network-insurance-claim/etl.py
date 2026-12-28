import csv
import sqlite3

FIELDS = ["patient", "insurer", "amount"]


def extract(path):
    with open(path, newline="") as f:
        return list(csv.DictReader(f))


def transform(rows):
    """Trim spaces, drop incomplete rows and duplicates."""
    clean = [tuple((r.get(f) or "").strip() for f in FIELDS) for r in rows]
    return list(dict.fromkeys(r for r in clean if all(r)))


def load(rows):
    db = sqlite3.connect("warehouse.db")
    with db:
        db.execute("DROP TABLE IF EXISTS records")
        db.execute("CREATE TABLE records (" + ", ".join(f'"{f}" TEXT' for f in FIELDS) + ")")
        db.executemany("INSERT INTO records VALUES (?, ?, ?)", rows)
    db.close()


if __name__ == "__main__":
    raw = extract("input.csv")
    clean = transform(raw)
    load(clean)
    print(f"Pharmacy Network Insurance Claim: read {len(raw)} rows, loaded {len(clean)}")
