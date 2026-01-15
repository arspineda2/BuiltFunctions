<?php //PINEDA, ANGEL RAPHAELLE S. - WD201
$caseChar = 'Holy Angel University'; // a
$countChar = 'ANGEL PINEDA'; // b
$removeChar = '/I/LIKE/DWEB/'; // c
$workWNum = 1.67; // d
$getFileInfo = 'xampp/htdocs/mod5/String_Functions.php';
$array = 
['B','A', 'D','C', 'F ','E'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    body {
        background: rgb(230, 227, 227);
    }
    .container {
        max-width: 800px;
        margin: 0 auto;
        background: rgb(255,255,255);
        border-radius:10px;
        padding: 40px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        border: 1px solid #e0e0e0;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
        font-size: 1rem;
        line-height: 1.6;
    }

    .table thead th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        color: #555;
        border-bottom: 2px solid #333;
    }

    .table th,
    .table td {
        text-align: left;
        padding: 20px 20px;
        border-bottom: 1px solid #e0e0e0;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }
    </style>
</head>

<body>
<h1>BUILT-IN FUNCTIONS</h1>

<h2>Changing the Case of Characters</h2>
<h5>$caseChar = 'Holy Angel University';</h5>
<table class="table">
    <thead>
        <tr>
            <th scope="col">NAME</th>
            <th scope="col">FUNCTION</th>
            <th scope="col">SAMPLE</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>Lowercase</td>
            <td>strtolower($caseChar)</td>
            <td><p><?php echo strtolower($caseChar); ?></p></td>
        </tr>
        <tr>
            <td>Uppercase</td>
            <td>strtoupper($caseChar)</td>
            <td><p><?php echo strtoupper($caseChar); ?></p></td>
        </tr>
        <tr>
            <td>Capitalize</td>
            <td>ucwords($caseChar)</td>
            <td><p><?php echo ucwords($caseChar); ?></p></td>
        </tr>
    </tbody>
</table>

<h2>Counting Characters and Words</h2>
<h5>$countChar = 'ANGEL PINEDA';</h5>

<table class="table">
    <thead>
        <tr>
            <th scope="col">NAME</th>
            <th scope="col">FUNCTION</th>
            <th scope="col">SAMPLE</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>Number of Characters</td>
            <td>strlen($countChar)</td>
            <td><p><?php echo strlen($countChar); ?></p></td>
        </tr>
        <tr>
            <td>Number of Words</td>
            <td>str_word_count($countChar)</td>
            <td><p><?php echo str_word_count($countChar); ?></p></td>
        </tr>
    </tbody>
</table>

<h2>Removing and Replacing Characters</h2>
<h5>$removeChar = '/I/LIKE/DWEB/';</h5>

<table class="table">
    <thead>
        <tr>
            <th scope="col">NAME</th>
            <th scope="col">FUNCTION</th>
            <th scope="col">SAMPLE</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>Remove whitespaces from left</td>
            <td>ltrim($removeChar, '/')</td>
            <td><p><?php echo ltrim($removeChar, '/'); ?></p></td>
        </tr>
        <tr>
            <td>Remove whitespaces from right</td>
            <td>rtrim($removeChar, '/')</td>
            <td><p><?php echo rtrim($removeChar, '/'); ?></p></td>
        </tr>
        <tr>
            <td>Remove whitespace from left and right.</td>
            <td>trim($removeChar, '/')</td>
            <td><p><?php echo trim($removeChar, '/'); ?></p></td>
        </tr>
        <tr>
            <td>String replace</td>
            <td>str_replace('LIKE', 'LOVE', $removeChar)</td>
            <td><p><?php echo str_replace('LIKE', 'LOVE', $removeChar); ?></p></td>
        </tr>
        <tr>
            <td>String ireplace</td>
            <td>str_ireplace('like', 'LOVE', $removeChar)</td>
            <td><p><?php echo str_ireplace('like', 'LOVE', $removeChar); ?></p></td>
        </tr>
        <tr>
            <td>String repeat</td>
            <td>str_repeat($removeChar, 2)</td>
            <td><p><?php echo str_repeat($removeChar, 2); ?></p></td>
        </tr>
    </tbody>
</table>

<h2>Other Built-in Functions</h2>
<h5>$workWNum = 1.67; </h5>
<h5>$getFileInfo = 'localhost/mod5/String_Functions.png';</h5>
<h5>$array = ['B','A', 'D','C', 'F ','E'];</h5>


<table class="table">
    <thead>
        <tr>
            <th scope="col">NAME</th>
            <th scope="col">FUNCTION</th>
            <th scope="col">SAMPLE</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>Round up</td>
            <td>ceil($workWNum)</td>
            <td><p><?php echo ceil($workWNum)  ?></p></td>
        </tr>
        <tr>
            <td>Round down</td>
            <td>floor($workWNum)</td>
            <td><p><?php echo floor($workWNum)  ?></p></td>
        </tr>
        <tr>
            <td>Is a number</td>
            <td>is_numeric($workWNum)</td>
            <td><p><?php echo is_numeric($workWNum) ?></p></td>
        </tr>
        <tr>
            <td>Returns the path to the directory the specified file is in.</td>
            <td>dirname($getFileInfo)</td>
            <td><p><?php echo dirname($getFileInfo)?></p></td>
        </tr>
        <tr>
            <td>Returns the basename of a file from a path</td>
            <td>basename($getFileInfo)</td>
            <td><p><?php echo basename($getFileInfo) ?></p></td>
        </tr>
        <tr>
            <td>Acending according to value</td>
            <td>asort($array)</td>
            <td><p><?php echo asort($array) ?></p><
        </tr>
        <tr>
            <td>Returns the number of items in the array.</td>
            <td>count($array)</td>
            <td><p><?php echo count($array)?></p></td>
        </tr>
        <tr>
            <td>Descending according to value</td>
            <td>rsort($array)</td>
            <td><p><?php echo rsort($array) ?></p></td>
        </tr>
        <tr>
            <td>Ascending according to value</td>
            <td>sort($array)</td>
            <td><p><?php echo sort($array) ?></p></td>
        </tr>
    </tbody>
</table>

</body>
</html>