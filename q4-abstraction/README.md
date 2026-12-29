# Question 4 – Abstraction (Report Exporters)

## Description

**Name:** Nana Abena Frema Agyemang  
**Student ID:** 22451577  
**Course:** DCIT 201

This program demonstrates abstraction in PHP using an interface, an abstract class and a trait.

The program exports student lab scores into two different formats:

- CSV for spreadsheets.
- Markdown for GitHub.

Both exporters follow the same export process but use different formatting.

## How the Interface Works

The `Exportable` interface defines two methods:

- `export(array $rows): string`
- `getFileExtension(): string`

Any class implementing this interface must provide these methods.

## How the Abstract Class Works

The `ReportExporter` abstract class implements the `Exportable` interface and uses the `Timestampable` trait.

It contains shared properties and methods for generating reports.

The `formatHeader()` and `formatRow()` methods are abstract because CSV and Markdown require different formatting.

The `export()` method is final because the overall export process should remain the same for every exporter. It builds the header, formats each row and adds the footer.

Making it final prevents child classes from changing the common export process.

## Role of the Trait

The `Timestampable` trait provides a reusable `stamp()` method.

It returns a message showing when the report was generated.

The trait allows the timestamp functionality to be reused without creating another parent class.

## Difference Between the Interface, Abstract Class and Trait

- **Interface:** Defines the methods that implementing classes must provide.
- **Abstract class:** Provides shared properties and functionality while leaving specific formatting methods for child classes.
- **Trait:** Provides reusable methods that can be included in a class.

## Testing

The program creates three student records and exports them using both `CsvExporter` and `MarkdownExporter`.

It also:

- Prints both reports.
- Saves the CSV report in the output folder.
- Saves the Markdown report in the output folder.
- Uses try/catch to demonstrate that the abstract `ReportExporter` class cannot be instantiated.

## Output Files

The generated reports are:

- `output/student_scores.csv`
- `output/student_scores.md`