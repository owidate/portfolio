#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#define FILE_NAME "data.csv"

static void input(const char *label, char *buf, int size) {
    printf("%s: ", label);
    if (!fgets(buf, size, stdin)) exit(0);
    buf[strcspn(buf, "\r\n")] = 0;
}

static void show(const char *term, int skip) {
    FILE *in = fopen(FILE_NAME, "r"), *out = skip ? fopen("tmp.csv", "w") : NULL;
    char line[1024];
    int n = 0;
    if (in) {
        while (fgets(line, sizeof line, in)) {
            n++;
            if (out) { if (n != skip) fputs(line, out); }
            else if (strstr(line, term)) printf("%d. %s", n, line);
        }
        fclose(in);
    }
    if (out) {
        fclose(out);
        remove(FILE_NAME);
        rename("tmp.csv", FILE_NAME);
    }
}

int main(void) {
    const char *fields[] = {"patient", "insurer", "amount"};
    char choice[16], value[256];
    for (;;) {
        input("\nPharmacy Network Insurance Claim [1 add, 2 list, 3 search, 4 delete, 0 exit]", choice, sizeof choice);
        if (choice[0] == '1') {
            FILE *f = fopen(FILE_NAME, "a");
            if (!f) return 1;
            for (int i = 0; i < 3; i++) {
                input(fields[i], value, sizeof value);
                fprintf(f, "%s%c", value, i < 2 ? ',' : '\n');
            }
            fclose(f);
        } else if (choice[0] == '2') show("", 0);
        else if (choice[0] == '3') { input("term", value, sizeof value); show(value, 0); }
        else if (choice[0] == '4') { input("number", value, sizeof value); if (atoi(value) > 0) show("", atoi(value)); }
        else if (choice[0] == '0') return 0;
    }
}
