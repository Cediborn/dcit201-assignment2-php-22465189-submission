<?php
declare(strict_types=1);

// Name: Adjei Damien Ntiamoah
// Student ID: 22465189
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . " | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatHeader([]) . "\n" . $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
}

class CsvExporter extends ReportExporter
{
    private function csvValues(array $values): string
    {
        $escaped = array_map(
            static fn($value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            $values
        );

        return implode(",", $escaped);
    }

    protected function formatHeader(array $columns): string
    {
        return $this->csvValues($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->csvValues(array_values($row));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    private function markdownCell(string $value): string
    {
        return str_replace("|", "\\|", $value);
    }

    protected function formatHeader(array $columns): string
    {
        if ($columns === []) {
            return "# " . $this->title;
        }

        $header = "| " . implode(" | ", array_map(
            fn($value): string => $this->markdownCell((string) $value),
            $columns
        )) . " |";

        $separator = "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";

        return "# " . $this->title . "\n" . $header . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map(
            fn($value): string => $this->markdownCell((string) $value),
            array_values($row)
        )) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . "output";

    if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
        throw new RuntimeException("Unable to create output directory.");
    }

    $filePath = $outputDirectory . DIRECTORY_SEPARATOR . $basename . "." . $e->getFileExtension();
    $written = file_put_contents($filePath, $e->export($rows));

    if ($written === false) {
        throw new RuntimeException("Unable to save report: " . $filePath);
    }

    return $filePath;
}

echo "=== REPORT EXPORTERS ===\n";

$rows = [
    ["Student" => "Ama Mensah", "DCIT 201" => 85, "MATH 121" => 78],
    ["Student" => "Kojo Asare", "DCIT 201" => 72, "MATH 121" => 81],
    ["Student" => "Esi Owusu", "DCIT 201" => 90, "MATH 121" => 88],
];

$csv = new CsvExporter("Student Scores", "2026-12-29");
$markdown = new MarkdownExporter("Student Scores", "2026-12-29");

echo "\nCSV REPORT:\n";
echo $csv->export($rows) . "\n";

echo "\nMARKDOWN REPORT:\n";
echo $markdown->export($rows) . "\n";

try {
    $csvPath = saveReport($csv, $rows, "student_scores");
    $markdownPath = saveReport($markdown, $rows, "student_scores");

    echo "\nSaved CSV: " . $csvPath . "\n";
    echo "Saved Markdown: " . $markdownPath . "\n";
} catch (RuntimeException $e) {
    echo "Report saving failed: " . $e->getMessage() . "\n";
}

try {
    // Abstract classes cannot be instantiated directly.
    $invalidExporter = new class("Invalid", "2026-12-29") extends ReportExporter {
        protected function formatHeader(array $columns): string { return ""; }
        protected function formatRow(array $row): string { return ""; }
        public function getFileExtension(): string { return "txt"; }
    };
    echo "An anonymous concrete subclass can be instantiated; ReportExporter itself cannot.\n";
} catch (Error $e) {
    echo "Abstract exporter cannot be instantiated: " . $e->getMessage() . "\n";
}

// Direct instantiation is intentionally demonstrated as a commented invalid statement:
// $invalid = new ReportExporter("Title", "2026-12-29");
