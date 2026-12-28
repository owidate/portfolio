import csv
from pathlib import Path

FIELDS = ["patient", "insurer", "amount"]
FILE = Path("data.csv")


def load():
    if not FILE.exists():
        return []
    with FILE.open(newline="") as f:
        return list(csv.reader(f))


def main():
    rows = load()
    while (choice := input("\nPharmacy Network Insurance Claim [1 add, 2 list, 3 search, 4 delete, 0 exit]: ")) != "0":
        if choice == "1":
            rows.append([input(f"{f}: ") for f in FIELDS])
        elif choice in ("2", "3"):
            term = input("term: ").lower() if choice == "3" else ""
            for i, row in enumerate(rows, 1):
                if term in ",".join(row).lower():
                    print(i, *row, sep=" | ")
        elif choice == "4":
            n = input("number: ")
            if n.isdigit() and 1 <= int(n) <= len(rows):
                rows.pop(int(n) - 1)
        with FILE.open("w", newline="") as f:
            csv.writer(f).writerows(rows)


if __name__ == "__main__":
    main()
