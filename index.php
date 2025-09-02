<?php
$server = "localhost";
$username = "root";
$password = "";
$dbName = "inotebook";

$connection = mysqli_connect($server, $username, $password, $dbName);
if (!$connection) {
    die("Error Connecting to Database: " . mysqli_connect_error());
}

if (isset($_POST["title"]) && isset($_POST["description"]) && isset($_POST["name"])) {
    $name = $_POST['name'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $addNoteQuery = "INSERT INTO `notes` (`name`, `title`, `description`) VALUES ('$name', '$title', '$description')";
    $addQueryResult = mysqli_query($connection, $addNoteQuery);

    if ($addQueryResult) {
        header("Location: index.php?success=1");
        exit();
    } else {
        header("Location: index.php?error=1");
        exit();
    }
}

if (isset($_POST['noteToDelete'])) {
    $sno = $_POST['noteToDelete'];
    $deleteQuery = "DELETE FROM `notes` WHERE `sno` = $sno";
    $deleteResult = mysqli_query($connection, $deleteQuery);
    if ($deleteResult) {
        header("Location: index.php?deleteSuccess=1");
        exit();
    } else {
        header("Location: index.php?deleteError=1");
        exit();
    }
}

if (isset($_POST['updateSno'])) {
    $updateSno = $_POST['updateSno'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $updateQuery = "UPDATE `notes` SET `title`='$title', `description`='$description' WHERE `sno` = $updateSno";
    $result = mysqli_query($connection, $updateQuery);

    if ($result) {
        header("Location: index.php?updateSuccess=1");
        exit();
    } else {
        header("Location: index.php?updateError=1");
        exit();
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iNotebook - Your Notebook on the cloud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body {
            background-color: #f0f2f5;
        }

        .navbar {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .container {
            max-width: 960px;
        }

        .card {
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        .form-container {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .btn-dark {
            background-color: #1a1a1a;
            border-color: #1a1a1a;
        }

        .btn-dark:hover {
            background-color: #333333;
            border-color: #333333;
        }
    </style>
</head>

<body>
    <nav class="navbar bg-white navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="http://localhost/Projects/InOTEBOOK/">iNotebook</a>
            <form class="d-flex" role="search">
                <input class="form-control me-2" id="search" type="search" placeholder="Search" aria-label="Search" />
                <button class="btn btn-outline-dark" id="searchBtn" type="submit">Search</button>
            </form>
        </div>
    </nav>

    <?php
    if (isset($_GET['success'])) {
        echo '<div class="alert alert-success alert-dismissible fade show mx-4 my-1" role="alert">
        <strong>Success</strong> The note has been added successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    } else if (isset($_GET['error'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show mx-4 my-1" role="alert">
        <strong>Error</strong> The note could not be added.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    }
    if (isset($_GET['deleteSuccess'])) {
        echo '<div class="alert alert-success alert-dismissible fade show mx-4 my-1" role="alert">
        <strong>Success</strong> The note has been deleted successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    } else if (isset($_GET['deleteError'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show mx-4 my-1" role="alert">
        <strong>Error</strong> The note could not be deleted.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    }
    if (isset($_GET['updateSuccess'])) {
        echo '<div class="alert alert-success alert-dismissible fade show mx-4 my-1" role="alert">
        <strong>Success</strong> The note has been updated successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    } else if (isset($_GET['updateError'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show mx-4 my-1" role="alert">
        <strong>Error</strong> The note could not be updated.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    }
    ?>

    <main class="container mx-auto px-2 my-4">
        <h2 class="my-2 text-center">iNotebook - Your notebook on the cloud</h2>
        <div class="form-container">
            <form action="http://localhost/Projects/InOTEBOOK/index.php" method="post">
                <div class="mb-3 d-none">
                    <input type="text" class="form-control" id="name" name="name">
                </div>
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title">
                </div>
                <div class="mb-3">
                    <label for="desc" class="form-label">Description</label>
                    <textarea class="form-control" id="desc" rows="3" name="description"></textarea>
                </div>
                <button type="submit" class="btn btn-dark">Add Note</button>
            </form>
        </div>
    </main>

    ---

    <section class="container mx-auto px-2 my-2">
        <h2 class="mb-5 text-center">Your Notes</h2>
        <div class="row g-4">
            <?php
            if ($connection) {
                $fetchSql = "SELECT * FROM `notes`";
                $result = mysqli_query($connection, $fetchSql);

                if ($result) {
                    $recordsNum = mysqli_num_rows($result);
                    if ($recordsNum > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<div class="col-sm-6 mb-3 mb-sm-0 cardContainer">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">' . $row['title'] . '</h5>
                                        <p class="card-text">' . $row['description'] . '</p>
                                        <div class="d-flex gap-2 mt-3">
                                            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#staticBackdrop' . $row['sno'] . '">
                                                Update
                                            </button>

                                            <div class="modal fade" id="staticBackdrop' . $row['sno'] . '" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel' . $row['sno'] . '" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5" id="staticBackdropLabel' . $row['sno'] . '">Update Note</h1>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="http://localhost/Projects/InOTEBOOK/index.php" method="post">
                                                            <div class="modal-body">
                                                                <div class="mb-3 d-none">
                                                                    <input type="text" class="form-control" id="updateSno" aria-describedby="nameHelp" name="updateSno" value="' . $row['sno'] . '">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="title" class="form-label">Title</label>
                                                                    <input type="text" class="form-control" id="title" aria-describedby="titleHelp" name="title" value="' . $row['title'] . '">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="desc" class="form-label">Description</label>
                                                                    <textarea class="form-control" id="desc" rows="3" name="description">' . $row['description'] . '</textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-success">Update</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <form action="index.php" method="post" onsubmit="return confirm(\'Are you sure you want to delete this note?\');">
                                                <input type="text" class="d-none" name="noteToDelete" value="' . $row['sno'] . '">
                                                <button class="btn btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                        }
                    } else {
                        echo "<h6 class='text-center'>No notes to display. Please add a note.</h6>";
                    }
                }
            }
            ?>
        </div>
    </section>

    <script>
        (function () {
            let userName = localStorage.getItem('userName');

            if (!userName) {
                userName = prompt('Please enter your name:');
                if (userName) {
                    localStorage.setItem('userName', userName);
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                const heading = document.querySelector('h2.my-4');
                const nameItem = document.querySelector('#name');
                if (heading && userName) {
                    heading.textContent = userName + "'s iNotebook - Your notebook on the cloud";
                    if (nameItem) {
                        nameItem.value = userName;
                    }
                }
            });
        })();
    </script>

    <script>
        const searchVal = document.querySelector("#search");
        const searchBtn = document.querySelector("#searchBtn");
        const notesContainer = document.querySelector('.row.g-4');
        const cardContainers = document.querySelectorAll('.cardContainer');

        searchBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const searchValue = searchVal.value.toLowerCase();

            cardContainers.forEach(container => {
                const title = container.querySelector('.card-title').innerText.toLowerCase();
                const description = container.querySelector('.card-text').innerText.toLowerCase();

                if (title.includes(searchValue) || description.includes(searchValue)) {
                    container.style.display = ''; // Show the card
                } else {
                    container.style.display = 'none'; // Hide the card
                }
            });
        });

    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

</body>

</html>