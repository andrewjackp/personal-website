<?php
/*
	E4P #03 — Printing Quotes

	INPUTS:
	-

	PROCESSING:
	-

	OUTPUTS:
	-

	CONSTRAINTS (from the book):
	-

	CHALLENGE I'm doing:
	-

	NOTES (what tripped me up / what I'd do in JS):
	-

	next:
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>#03 Printing Quotes</title>
</head>
<body>

	<a href="../">&larr; All exercises</a>

	<h1>#03 Printing Quotes</h1>

<?php
$author = "";
$quote = "";
$result = "";
$errors = [];

const MAX_AUTHOR_LEN = 50;
const MAX_QUOTE_LEN = 75;

function getInput($key) {
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function validateQuote($author, $quote) {
    $errors = [];

    if ($quote === "") {
        $errors[] = "Please enter a quote";
    }

    if (mb_strlen($quote) > MAX_QUOTE_LEN) {
        $errors[] = 'Quote must be no more than ' . MAX_QUOTE_LEN . ' characters.';
    }

    if (mb_strlen($author) > MAX_AUTHOR_LEN) {
        $errors[] = 'Author must be no more than ' . MAX_AUTHOR_LEN . ' characters.';
    }

    return $errors;
}

function getQuote($author, $quote) {
    return $author . ' says "' . $quote . '"';
}

function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if (isset($_POST['author'])) {
    $author = getInput('author');
    $quote = getInput('quote');
    $quote = trim($quote, '"');

    if ($author === "") {
        $author = "unknown";
    }

    $errors = validateQuote($author, $quote);

    if (empty($errors)) {
        $result = getQuote($author, $quote);
    }
}
?>

<?php if ($result !== ""): ?>
    <p><?= escape($result) ?></p>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= escape($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">
    <label for="author">Enter an author</label>
    <input type="text" id="author" name="author" value="<?= escape($author) ?>">

    <label for="quote">Enter a quote</label>
    <input type="text" id="quote" name="quote" value="<?= escape($quote) ?>">

    <button type="submit">Submit</button>
</form>

</body>
</html>
