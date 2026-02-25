<?php

echo "<pre>";

class Book {
    public string $title;
    public string $author;
    public int $year;
    public bool $isAvailable;

    // Constructor to initialize book properties
    public function __construct(string $title, string $author, int $year, bool $isAvailable = true) {
        $this->title       = $title;
        $this->author      = $author;
        $this->year        = $year;
        $this->isAvailable = $isAvailable;
    }

    // Sets isAvailable to false (borrow the book)
    public function borrowBook(): void {
        if (!$this->isAvailable) {
            echo "❌ Sorry, \"{$this->title}\" is currently unavailable.\n";
            return;
        }
        $this->isAvailable = false;
        echo "✅ You have successfully borrowed \"{$this->title}\".\n";
    }

    // Sets isAvailable to true (return the book)
    public function returnBook(): void {
        if ($this->isAvailable) {
            echo "⚠️ \"{$this->title}\" was not borrowed.\n";
            return;
        }
        $this->isAvailable = true;
        echo "✅ \"{$this->title}\" has been returned successfully.\n";
    }

    // Prints all book details in a readable format
    public function displayBookInfo(): void {
        $availability = $this->isAvailable ? "Available ✅" : "Not Available ❌";
        echo "📖 Book Information:\n";
        echo "   Title     : {$this->title}\n";
        echo "   Author    : {$this->author}\n";
        echo "   Year      : {$this->year}\n";
        echo "   Status    : {$availability}\n";
        echo "----------------------------\n";
    }
}


// --- Usage Example ---

$book = new Book("Noli Me Tangere", "José Rizal", 1887);

$book->displayBookInfo();
$book->borrowBook();
$book->displayBookInfo();
$book->borrowBook();
$book->returnBook();
$book->displayBookInfo();

echo "</pre>";
?>