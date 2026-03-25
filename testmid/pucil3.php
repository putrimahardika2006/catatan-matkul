<?php

class Book {

    public $title;
    public $author;
    public $isBorrowed = false;

    public function __construct($title, $author) {
        $this->title = $title;
        $this->author = $author;
    }

    public function borrow() {
        if (!$this->isBorrowed) {
            $this->isBorrowed = true;
        }
    }

    public function returnBook() {
        $this->isBorrowed = false;
    }

    public function getStatus() {
        return $this->isBorrowed ? "Borrowed" : "Available";
    }
}

class Library {

    public $books = [];

    public function addBook(Book $book) {
        $this->books[] = $book;
    }

    public function listBooks() {
        foreach ($this->books as $book) {
            echo $book->title . " - " . $book->getStatus() . "<br>";
        }
    }
}


// ================= MAIN PROGRAM =================

$library = new Library();

$book1 = new Book("The Great Gatsby", "F. Scott Fitzgerald");
$book2 = new Book("1984", "George Orwell");

$library->addBook($book1);
$library->addBook($book2);

// Borrow one book
$book1->borrow();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Library System</title>
</head>
<body>

<p><?php echo $book1->title . " has been borrowed."; ?></p>

<p>Status:<br>
<?php $library->listBooks(); ?>
</p>

<?php
$book1->returnBook();
?>

<p>After returning the book:<br>
<?php $library->listBooks(); ?>
</p>

</body>
</html>