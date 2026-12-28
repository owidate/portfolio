import java.nio.file.*;
import java.util.*;

public class Main {
    public static void main(String[] args) throws Exception {
        String[] fields = {"patient", "insurer", "amount"};
        Path file = Path.of("data.csv");
        List<String> rows = Files.exists(file) ? new ArrayList<>(Files.readAllLines(file)) : new ArrayList<>();
        Scanner in = new Scanner(System.in);
        while (true) {
            System.out.print("\nPharmacy Network Insurance Claim [1 add, 2 list, 3 search, 4 delete, 0 exit]: ");
            String choice = in.nextLine();
            if (choice.equals("0")) return;
            if (choice.equals("1")) {
                List<String> values = new ArrayList<>();
                for (String f : fields) { System.out.print(f + ": "); values.add(in.nextLine()); }
                rows.add(String.join(",", values));
            } else if (choice.equals("2") || choice.equals("3")) {
                String term = "";
                if (choice.equals("3")) { System.out.print("term: "); term = in.nextLine(); }
                for (int i = 0; i < rows.size(); i++)
                    if (rows.get(i).contains(term)) System.out.println((i + 1) + ". " + rows.get(i));
            } else if (choice.equals("4")) {
                System.out.print("number: ");
                try { rows.remove(Integer.parseInt(in.nextLine()) - 1); }
                catch (RuntimeException e) { System.out.println("Invalid number"); }
            }
            Files.write(file, rows);
        }
    }
}
