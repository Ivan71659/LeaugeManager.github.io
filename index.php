<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF=B">
	<meta name="viewport" content="width=device=width, initial=scale=1.0">
    <title>Sports League Tracker</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e;
            color: #eaeaea;
            padding: 30px;
        }

        h1 {
            font-size: 2rem;
            color: #e94560;
            margin-bottom: 10px;
        }

        h2 {
            font-size: 1.3rem;
            color: #a8a8b3;
            margin: 20px 0 10px;
        }

        form {
            display: inline-block;
            margin: 5px;
        }

        button {
            background-color: #e94560;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.95rem;
            transition: background-color 0.2s;
        }

        button:hover {
            background-color: #c73652;
        }

        tr form button {
            background-color: #16213e;
            border: 1px solid #e94560;
            color: #eaeaea;
            margin: 4px 0;
            width: 220px;
            text-align: left;
            padding: 8px 14px;
        }

        tr form button:hover {
            background-color: #e94560;
        }

        label {
            display: inline-block;
            width: 100px;
            margin: 8px 0;
        }

        input[type="text"] {
            background-color: #16213e;
            border: 1px solid #e94560;
            color: #eaeaea;
            padding: 6px 10px;
            border-radius: 4px;
            margin-bottom: 6px;
        }

        select {
            background-color: #16213e;
            border: 1px solid #e94560;
            color: #eaeaea;
            padding: 6px 10px;
            border-radius: 4px;
        }

        td {
            padding: 6px 10px;
        }

        .league-buttons {
            display: flex;
            flex-direction: row;
            gap: 10px;
            margin-bottom: 20px;
        }

        .team-buttons {
            display: flex;
            flex-direction: row;
            gap: 10px;
            margin-bottom: 20px;
        }

        .team-info {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <h1>Sports League Tracker</h1>
    <h2>Leauges</h2>
    
	<?php
    $db = new SQLite3 ('sports.db');
    
    $db->exec("
    CREATE TABLE IF NOT EXISTS league (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        league_name TEXT
    )");

    $db->exec("
    CREATE TABLE IF NOT EXISTS team(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT,
        city TEXT
    )");

    $db->exec("
    CREATE TABLE IF NOT EXISTS league_team (
        league_id INTEGER,
        team_id INTEGER,
        PRIMARY KEY (league_id, team_id),
        FOREIGN KEY (league_id) REFERENCES league(id),
        FOREIGN KEY (team_id) REFERENCES team(id)
    )");

    $leagueCount = $db->querySingle("SELECT COUNT(*) FROM league");

    if ($leagueCount == 0) {
        $db->exec("INSERT INTO league (league_name) VALUES ('MLB')");
        $db->exec("INSERT INTO league (league_name) VALUES ('NHL')");
        $db->exec("INSERT INTO league (league_name) VALUES ('NFL')");

        // MLB
        $db->exec("INSERT INTO team (name, city) VALUES ('New York Yankees', 'New York')");
        $db->exec("INSERT INTO team (name, city) VALUES ('Los Angeles Dodgers', 'Los Angeles')");
        $db->exec("INSERT INTO team (name, city) VALUES ('Chicago Cubs', 'Chicago')");
        
        // NHL
        $db->exec("INSERT INTO team (name, city) VALUES ('Toronto Maple Leafs', 'Toronto')");
        $db->exec("INSERT INTO team (name, city) VALUES ('Edmonton Oilers', 'Edmonton')");
        $db->exec("INSERT INTO team (name, city) VALUES ('Vancouver Canucks', 'Vancouver')");
        
        // NFL
        $db->exec("INSERT INTO team (name, city) VALUES ('Kansas City Chiefs', 'Kansas City')");
        $db->exec("INSERT INTO team (name, city) VALUES ('San Francisco 49ers', 'San Francisco')");
        $db->exec("INSERT INTO team (name, city) VALUES ('Philadelphia Eagles', 'Philadelphia')");

        $db->exec("INSERT INTO league_team (league_id, team_id) VALUES (1,1)");
        $db->exec("INSERT INTO league_team (league_id, team_id) VALUES (1,2)");
        $db->exec("INSERT INTO league_team (league_id, team_id) VALUES (1,3)");

        $db->exec("INSERT INTO league_team (league_id, team_id) VALUES (2,4)");
        $db->exec("INSERT INTO league_team (league_id, team_id) VALUES (2,5)");
        $db->exec("INSERT INTO league_team (league_id, team_id) VALUES (2,6)");

        $db->exec("INSERT INTO league_team (league_id, team_id) VALUES (3,7)");
        $db->exec("INSERT INTO league_team (league_id, team_id) VALUES (3,8)");
        $db->exec("INSERT INTO league_team (league_id, team_id) VALUES (3,9)");
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $action = $_POST['action']; 
        
        if($action == "add_team"){
            $team_name = $_POST["team_name"];
            $city = $_POST["city"];
            $league_id = intval($_POST["league"]);
            $db->exec ("INSERT INTO team (name, city) VALUES ('$team_name', '$city')");

            $team_id = $db->querySingle("SELECT COUNT(*) FROM team") + 1;
            $db->exec ("INSERT INTO league_team (league_id, team_id) VALUES ('$league_id', '$team_id')");
        }
        
        else if($action == "show_mlb"){
            $result = $db->query("
                SELECT * FROM team
                JOIN league_team ON team.id = league_team.team_id
                WHERE league_team.league_id = 1
            ");
        }

        else if($action == "show_nhl"){
            $result = $db->query("
                SELECT * FROM team
                JOIN league_team ON team.id = league_team.team_id
                WHERE league_team.league_id = 2
            ");
        }

        else if($action == "show_nfl"){
            $result = $db->query("
                SELECT * FROM team
                JOIN league_team ON team.id = league_team.team_id
                WHERE league_team.league_id = 3
            ");
        }
    }

    if (isset($result)) {   
        echo "<div class='team-buttons'>";     
        while($row = $result->fetchArray (SQLITE3_ASSOC)){ 
            echo "<tr>";
    
            echo "<form method = 'post' action = 'index.php'>";
                echo "<input type='hidden' name='action' value='show_team_info'>";
                echo "<input type='hidden' name='team_id' value='". $row['id']. "'>";
                echo "<button type = 'submit'>" . $row ['name'] . "</button>";
            echo "</form>";
            
            echo "</tr>";       
        }
        echo "</div>";
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $action = $_POST['action']; 
        
        if($action == "show_team_info"){
            $team_id = intval($_POST['team_id']);
            $result2 = $db->query ("SELECT * FROM team WHERE id = " . $team_id);
            
            while($row = $result2->fetchArray (SQLITE3_ASSOC)){ 
                echo "<tr>";
                echo "<td>Name: " . $row ['name'] . "</td>";
                echo "<td>City: " . $row ['city'] . "</td>";
                echo "</tr>";  
            }
        }
    }
    ?>
    
    <div class="league-buttons">
        <form method = "post" action = "index.php">
            <input type="hidden" name="action" value="show_mlb">
            <button type = "submit">MLB</button>
        </form>
        
        <form method="post" action = "index.php">
            <input type="hidden" name ="action" value="show_nhl">
            <button type = "submit">NHL</button>
        </form>

        <form method="post" action = "index.php">
            <input type="hidden" name = "action" value="show_nfl">
            <button type = "submit">NFL</button>
        </form>
    </div>

    <h2>Add a Team</h2>
    <form method = "post" action = "index.php">
        <input type = "hidden" name = "action" value = "add_team">

        <label>Team Name:</label>
        <input type = "text" required name = "team_name">
        <br>

        <label>City:</label>
        <input type = "text" required name = "city">
        <br>

        <label>League:</label>
		<select name = "league"> 
			<option value = "1">MLB</option>
			<option value = "2">NHL</option>
			<option value = "3">NFL</option>
		</select>
		</select>
        <br>

        <button type = "submit">Add team</button>
    </form>

</body>
</html>
