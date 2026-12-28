#include <fstream>
#include <iostream>
#include <string>
#include <vector>

int main() {
    const std::vector<std::string> fields = {"patient", "insurer", "amount"};
    std::vector<std::string> rows;
    std::string line, choice;
    std::ifstream in("data.csv");
    while (std::getline(in, line)) rows.push_back(line);
    while (std::cout << "\nPharmacy Network Insurance Claim [1 add, 2 list, 3 search, 4 delete, 0 exit]: " && std::getline(std::cin, choice) && choice != "0") {
        if (choice == "1") {
            std::string row, value;
            for (const auto &f : fields) {
                std::cout << f << ": ";
                std::getline(std::cin, value);
                row += (row.empty() ? "" : ",") + value;
            }
            rows.push_back(row);
        } else if (choice == "2" || choice == "3") {
            std::string term;
            if (choice == "3") { std::cout << "term: "; std::getline(std::cin, term); }
            for (size_t i = 0; i < rows.size(); i++)
                if (rows[i].find(term) != std::string::npos) std::cout << i + 1 << ". " << rows[i] << '\n';
        } else if (choice == "4") {
            std::cout << "number: ";
            std::getline(std::cin, line);
            size_t n = std::strtoul(line.c_str(), nullptr, 10);
            if (n >= 1 && n <= rows.size()) rows.erase(rows.begin() + (n - 1));
        }
        std::ofstream out("data.csv");
        for (const auto &r : rows) out << r << '\n';
    }
}
