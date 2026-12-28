<?php
$fields = ['patient', 'insurer', 'amount'];
$rows = file_exists('data.json') ? json_decode(file_get_contents('data.json'), true) : [];
function ask(string $label): string { echo "$label: "; $v = fgets(STDIN); if ($v === false) exit; return trim($v); }

while (($choice = ask("\nPharmacy Network Insurance Claim [1 add, 2 list, 3 search, 4 delete, 0 exit]")) !== '0') {
    if ($choice === '1') {
        $rows[] = array_map('ask', $fields);
    } elseif ($choice === '2' || $choice === '3') {
        $term = $choice === '3' ? ask('term') : '';
        foreach ($rows as $i => $row) {
            $line = implode(' | ', $row);
            if ($term === '' || stripos($line, $term) !== false) echo ($i + 1) . ". $line\n";
        }
    } elseif ($choice === '4') {
        array_splice($rows, max((int) ask('number') - 1, 0), 1);
    }
    file_put_contents('data.json', json_encode($rows));
}
