<?php  
	require 'connect.php';

	$player_name = '';
	$age = '';
	$city_id = '';

	if ($_SERVER['REQUEST_METHOD'] === "POST") {
		$player_name = trim($_POST['player_name'] ?? '');
		$age = trim($_POST['age'] ?? '');
		$city_id = trim($_POST['city_id'] ?? '');

		$Insert = $pdo -> prepare("INSERT INTO exam_players(player_name, age, city_id) VALUES (:name, :age, :city)");
		$Insert -> execute(["name" => $player_name, "age" => $age, "city" => $city_id]);

		header("Location: index.php");
		exit();
	};

	$sql = $pdo -> query("SELECT p.player_name, p.age, c.city_name FROM exam_players p INNER JOIN exam_cities c ON p.city_id = c.city_id;");
	$players = $sql -> fetchAll()

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Players</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1>Players</h1>
	<form method="post">
		<input type="text" name="player_name" placeholder="Player Name" required>
		<input type="number" name="age" placeholder="Player Age" required>
		<input type="number" name="city_id" placeholder="Player City" required>
		<button type="submit">Add player</button>
	</form>

	<table>
		<tr>
			<th>player_name</th>
			<th>age</th>
			<th>city_name</th>
		</tr>		
		<?php foreach ($players as $player) { ?>
			<tr>
				<td><?=htmlspecialchars($player['player_name'])?></td>
				<td><?=htmlspecialchars($player['age'])?></td>
				<td><?=htmlspecialchars($player['city_name'])?></td>
			</tr>
		<?php } ?>

	</table>
</body>
</html>
