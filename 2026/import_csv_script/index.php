<?php

    define("ip", "127.0.0.1");
    define("user", "root");
    define("password", "");

    error_reporting(0);

    function error_response($error = "something broke :(") {
        $json = new stdClass();
        $json->status = "failure";
        $json->reason = $error; 
        echo json_encode($json);
        exit(0);
    }

    function getDatabases() {
        $conn = mysqli_connect(ip, user, password);
        if (!$conn) error_response("SQL connection failed");
        $databases = array();
        $result = mysqli_query($conn, "SHOW DATABASES");
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_row($result)) {
                $databases[] = $row[0];
            }
        }
        mysqli_close($conn);
        $json = new stdClass();
        $json->status = "success";
        $json->databases = $databases;
        echo json_encode($json);
    }

    enum Types: int {
        case TEXT = 6;
        case VARCHAR255 = 5;
        case DATE = 3;
        case DATETIME = 4;
        case DECIMAL = 2;
        case INT = 1;
        case UNASSIGNED = 0;
    }

    function determineType($input) {
        $date_char = array("/", "-");
        if (is_numeric($input) && str_contains($input, ".")) {
            return Types::DECIMAL->value;
        } else if ((str_contains($input, "-") || str_contains($input, "/")) &&
            is_numeric(str_replace($date_char, "", $input))) {
            return (str_contains($input, " ")) ? Types::DATETIME->value : Types::DATE->value;
        } else if (is_numeric($input)) {
            return Types::INT->value;
        } else if (strlen($input) < 255) {
            return Types::VARCHAR255->value;
        } else {
            return Types::TEXT->value;
        }
    }

    function makeQuery($file) {
        chdir("uploaded/");
        $working = str_replace("\\", "/", getcwd());
        $query = "LOAD DATA LOCAL INFILE '" . $working . "/" . $file . "' INTO TABLE "
            . $_POST["table_name"] . " FIELDS TERMINATED BY '" . $_POST["delimit"]
            . "' ENCLOSED BY '" . $_POST["enclosed_by"] . "' LINES TERMINATED BY '"
            . $_POST["escape"] . "'";
        if ($_POST["first_row"] == "true") $query = $query . " IGNORE 1 LINES";
        $query = $query . ";";
        chdir("../");
        return $query;
    }

    function constructTable($csv, $limit) {
        $table = "CREATE TABLE " . $_POST["table_name"] . "(";
        $columns = array();
        if($_POST["first_row"] == "true") {
            for ($i = 0; $i < count($csv[0]); $i++) {
                $columns[] = preg_replace("/[^a-zA-Z0-9]/", "_", $csv[0][$i]);    
            }
        } else {
            for ($i = 0; $i < count($csv[0]); $i++) {
                $columns[] = "Column" . $i;
            }
        }
        $datatype = array_fill(0, count($csv[0], 0), Types::UNASSIGNED->value);
        for ($i = 0; $i < count($csv, 0); $i++) {
            if ($_POST["first_row"] == "true" && $i == 0) continue;
            for ($j = 0; $j < count($csv[$i], 0); $j++) {
                $returned = determineType($csv[$i][$j]);
                if ($returned > $datatype[$j]) $datatype[$j] = $returned;
            }      
        }

        if (count($columns) != count($csv[0])) error_response();
        for ($i = 0; $i < count($datatype, 0); $i++) {
            switch ($datatype[$i]) {
                case Types::TEXT->value:  
                    $table = $table . $columns[$i] . " text";
                    break;
                case Types::VARCHAR255->value:
                    $table = $table . $columns[$i] . " varchar(255)";
                    break;
                case Types::DATE->value:
                    $table = $table . $columns[$i] . " date";
                    break;
                case Types::DATETIME->value:
                    $table = $table . $columns[$i] . " datetime";
                    break;
                case Types::DECIMAL->value:
                    $table = $table . $columns[$i] . " decimal(10, 3)";
                    break;
                case Types::INT->value:
                    $table = $table . $columns[$i] . " int";
                    break;
                default:
                    $table = $table . $columns[$i] . " text";
                    break;
            }
            if ($i != (count($columns) - 1)) $table = $table . ", ";
        }
        if ($_POST["add_id"] == "true") {
            $table = $table . ", id int unsigned not null auto_increment, primary key (id)";
        }
        $table = $table . ");";
        return $table;
    }

    function action() {
        header("Content-Type: application/json");

        if ($_POST["action"] == "database") {
            getDatabases();
        } 

        if ($_POST["action"] == "upload") {
            if (!isset($_POST["delimit"], $_POST["first_row"], $_POST["enclosed_by"], 
                $_POST["rows"], $_POST["database"], $_POST["table_name"],
                $_POST["add_id"], $_POST["escape"]))
            error_response("Not enough arguments!");

            if (!isset($_FILES["csv"]["tmp_name"])) error_response("File not uploaded!");
            if (!is_dir("uploaded")) mkdir("uploaded");
            $file_location = "uploaded/" . basename($_FILES["csv"]["name"]);
            $filename = basename($_FILES["csv"]["name"]);
            $mime = array('application/vnd.ms-excel','text/plain','text/csv','text/tsv');
            if (!in_array($_FILES["csv"]["type"], $mime)) error_response("Incorrect file type!");
            $file = fopen($_FILES["csv"]["tmp_name"], "r");
            $rows = array();
            $limit = ($_POST["first_row"] == "true") ? $_POST["rows"] + 1: $_POST["rows"];
            try {
                for ($i = 0; $i < $limit; $i++) {
                    if (!$rows[] = fgetcsv($file, null, $_POST["delimit"], $_POST["enclosed_by"]))
                        throw new Exception("File parse error (try reducing the row count)");
                }
            } catch (Exception $error) {
                fclose($file);
                error_response($error->getMessage());
            }
            fclose($file);
            if (file_exists($file_location)) unlink($file_location); 
            if (!move_uploaded_file($_FILES["csv"]["tmp_name"], $file_location)) error_response("Server failed to move file");
            $table = constructTable($rows, $limit);
            $loaddata = makeQuery($filename);
            $json = new stdClass();
            $json->status = "success";
            $json->database = $_POST["database"];
            $json->table = $table;
            $json->loaddata = $loaddata;
            echo json_encode($json);
        }

        if ($_POST["action"] == "import") {
            if(!isset($_POST["database"], $_POST["query"])) error_response("Not enough arguments!");
            $conn = mysqli_connect(ip, user, password, $_POST["database"]);
            if (!$conn) error_response("SQL connection failed");
            mysqli_options($conn, MYSQLI_OPT_LOCAL_INFILE, 1);
            $response = array();
            $json = new stdClass();
            try {
                $i = 1;
                mysqli_multi_query($conn, strval($_POST["query"]));
                $response[] = "Query #" . $i . ": Query OK"; 
                while (mysqli_next_result($conn)) {
                    $i++;
                    $response[] = "Query #" . $i . ": Query OK"; 
                }
                $json->status = "success";
            } catch (mysqli_sql_exception $error) {
                $json->status = "error";
                $response[] = "Query #" . $i . ": SQL Error: " . $error->getMessage();
            }
            $json->response = $response;
            mysqli_close($conn);
            echo json_encode($json);
        }
        exit(0);
    }

    if (isset($_POST["action"])) action();
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import CSV</title>
</head>
<body>
    <main id="main">
        <noscript>Enable JavaScript for this app to work!</noscript>
    </main>
</body>
<script src="index.js"></script>
</html>