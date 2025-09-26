<?php

require_once('Book.php');

$books = [
    1 => [
        'title' => 'The Great Gatsby',
        'author' => 'F. Scott Fitzgerald',
        'status' => 'not available'
    ],
    2 => [
        'title' => '1984',
        'author' => 'George Orwell',
        'status' => 'available'
    ],
    3 => [
        'title' => 'Pride and Prejudice',
        'author' => 'Jane Austen',
        'status' => 'not available'
    ],
    4 => [
        'title' => 'Jelgava 94', // Laba grāmata 
        'author' => 'Jānis Joņevs',
        'status' => 'available'
    ]
];

function addBook(&$books) {
    $title = readline("Enter title: ");
    $author = readline("Enter authors name: ");
    $status = readline("Enter books status: ");
    $books[] = ['title' => $title, 'author' => $author, 'status' => $status];
}

function deleteBook(&$books) {
    $id = readline("Enter book ID you want to delete: ");
    unset($books[$id]);
}

function displayBook($id, $book) {
    echo "ID: {$id} // Title: ". $book['title'] . " // Author: " . $book['author'] . " // Status: " . $book['status'] . "\n\n";
}

function setStatus(&$books) {
    $id = readline("Enter the books ID to change the status: ");
    $status = readline("Set the books status: ");
    if (isset($books[$id['status']])) {
        unset($books[$id['status']]);
        $books[$id['status']] = $status;
    }
}

echo "\n\nWelcome to the Library\n";

do {
    echo "\n\n";
    echo "1 - show all books\n";
    echo "2 - show a book\n";
    echo "3 - add a book\n";
    echo "4 - delete a book\n";
    echo "5 - set a status\n";
    echo "6 - quit\n\n";
    $choice = readline("Choose an operation: ");
    
    switch ($choice) {
        case 1:
            foreach ($books as $id => $book) {
                displayBook($id, $book);
            }
            
            break;
            case 2:
                $id = readline("Enter book id: ");
                displayBook($id, $books[$id]);

            break;
        case 3:
            addBook($books);
            break;
        case 4:
            deleteBook($books);
            break;
        case 5:
            setStatus($books);
            break;
        case 6:
            echo "Goodbye!\n";
            break;
        case 13:
            print_r($books); // hidden option to see full $books content
            break;
        default:
            echo "Invalid choice\n";
    };

} while ($choice == true);