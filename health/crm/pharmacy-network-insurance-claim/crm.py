import sqlite3

FIELDS = ["patient", "insurer", "amount"]
STAGES = ("new", "contacted", "active", "closed")


def main():
    db = sqlite3.connect("crm.db")
    cols = ", ".join(f'"{f}" TEXT' for f in FIELDS)
    db.execute(f"CREATE TABLE IF NOT EXISTS records (id INTEGER PRIMARY KEY, {cols}, stage TEXT DEFAULT 'new')")
    while (choice := input("\nPharmacy Network Insurance Claim CRM [1 add, 2 list, 3 set stage, 4 report, 0 exit]: ")) != "0":
        if choice == "1":
            names = ", ".join(f'"{f}"' for f in FIELDS)
            db.execute(f"INSERT INTO records ({names}) VALUES (?, ?, ?)", [input(f"{f}: ") for f in FIELDS])
        elif choice == "2":
            for row in db.execute("SELECT * FROM records"):
                print(*row, sep=" | ")
        elif choice == "3":
            key, stage = input("id: "), input(f"stage {STAGES}: ")
            if stage in STAGES:
                db.execute("UPDATE records SET stage = ? WHERE id = ?", (stage, key))
        elif choice == "4":
            for row in db.execute("SELECT stage, COUNT(*) FROM records GROUP BY stage"):
                print(*row, sep=": ")
        db.commit()


if __name__ == "__main__":
    main()
