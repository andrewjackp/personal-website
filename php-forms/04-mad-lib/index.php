<?php

		$fields = [
    		'noun' => 'Noun',
    		'verb' => 'Verb',
    		'adjective' => 'Adjective',
    		'adverb' => 'Adverb',
		];

		$words = [];
		$errors = [];

		$result = "";

		const MAX_WORD_LEN = 20;

		function getInput($key) {
    		$value = $_POST[$key] ?? "";
    		return is_string($value) ? trim($value) : "";
		}

		function escape($value) {
    		return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
		}

		function validateWord($value, $label) {
			$errors = [];

			if ($value === "") {
      		$errors[] = $label . ' is required.';
    		}

    		if (mb_strlen($value) > MAX_WORD_LEN) {
        		$errors[] = $label . ' must be no more than ' . MAX_WORD_LEN . ' characters.';
    		}


			return $errors;
		}

		function buildStory($words) {
			return 'Do you ' . $words['verb'] . ' your ' . $words['adjective'] . ' ' . $words['noun'] . ' ' . $words['adverb'] . '?';
		}

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    		foreach ($fields as $key => $label) {
        		$words[$key] = getInput($key);
        		$errors = array_merge($errors, validateWord($words[$key], $label));
   	}

    	if (empty($errors)) {
        $result = buildStory($words);
   	}
	}

	?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>#04 Mad Lib</title>
</head>
<body>

	<a href="../">&larr; All exercises</a>

	<h1>#04 Mad Lib</h1>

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
    <?php foreach ($fields as $key => $label): ?>
        <label for="<?= $key ?>"><?= $label ?></label>
        <input
            type="text"
            id="<?= $key ?>"
            name="<?= $key ?>"
            value="<?= escape($words[$key] ?? '') ?>"
        >
    <?php endforeach; ?>

    <button type="submit">Submit</button>
	</form>

</body>
</html>
