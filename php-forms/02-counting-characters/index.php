<?php
/*
	E4P #02 — Counting the Number of Characters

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


	show the form asking user to type a STRING. if the input is not empty, submit.

	number of characters is counted upon submit

	the user's inputted string and number of characters is displayed together.
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>#02 Counting the Number of Characters</title>
</head>
<body>

	<a href="../">&larr; All exercises</a>

	<h1>#02 Counting the Number of Characters</h1>


<?php
$userStr = "";
$errors = [];
$result = "";

const MAX_INPUT_LENGTH = 40;

function getInput($key) {
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function validateText($userStr) {
    $errors = [];

    if ($userStr === "") {
        array_push($errors, 'Please enter at least one character.');
    }

    if (mb_strlen($userStr) > MAX_INPUT_LENGTH) {
        array_push($errors, 'Input must be no more than ' . MAX_INPUT_LENGTH . ' characters.');
    }

    return $errors;
}

function countChars($userStr) {
    $noSpaces = str_replace(' ', '', $userStr);
    return "$userStr has " . mb_strlen($noSpaces) . " characters.";
}

function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if (isset($_POST['userStr'])) {
    $userStr = getInput('userStr');
    $errors = validateText($userStr);

    if (empty($errors)) {
        $result = countChars($userStr);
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
    <label for="userStr">Enter something with less than 40 characters</label>
    <input type="text" id="userStr" name="userStr" value="<?= escape($userStr) ?>">
    <button type="submit">Submit</button>
</form>

</body>
</html>
