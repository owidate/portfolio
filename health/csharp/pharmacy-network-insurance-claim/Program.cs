using System;
using System.Collections.Generic;
using System.IO;

string[] fields = {"patient", "insurer", "amount"};
var rows = File.Exists("data.csv") ? new List<string>(File.ReadAllLines("data.csv")) : new List<string>();
while (true)
{
    Console.Write("\nPharmacy Network Insurance Claim [1 add, 2 list, 3 search, 4 delete, 0 exit]: ");
    var choice = Console.ReadLine();
    if (choice is null or "0") break;
    if (choice == "1")
    {
        var values = new List<string>();
        foreach (var f in fields) { Console.Write(f + ": "); values.Add(Console.ReadLine() ?? ""); }
        rows.Add(string.Join(",", values));
    }
    else if (choice is "2" or "3")
    {
        var term = "";
        if (choice == "3") { Console.Write("term: "); term = Console.ReadLine() ?? ""; }
        for (var i = 0; i < rows.Count; i++)
            if (rows[i].Contains(term)) Console.WriteLine($"{i + 1}. {rows[i]}");
    }
    else if (choice == "4")
    {
        Console.Write("number: ");
        if (int.TryParse(Console.ReadLine(), out var n) && n >= 1 && n <= rows.Count) rows.RemoveAt(n - 1);
    }
    File.WriteAllLines("data.csv", rows);
}
