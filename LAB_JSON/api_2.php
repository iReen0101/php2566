<?php
class api
{
	private $dbConn;

	//Constructor - open DB connection
	function __construct()
	{   
		//Read JSON data to ARRAY		 
		$dbInfo = json_decode(file_get_contents('dbConfig.json'), TRUE);
        try {
			$this->dbConn = new PDO("mysql:host={$dbInfo["host"]}; dbname={$dbInfo["database"]}", $dbInfo["user"], $dbInfo["password"]);
			
			//$this->dbConn = new PDO("mysql:host=$host; dbname=$dbname", $user, $passwd);

            $this->dbConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
			die();
        }
	}

	//Destructor - close DB connection
	function __destruct()
	{
		$this->dbConn = null;
	}

	//Get the list of Dept and return data on JSON format	 
	function listDept()
	{
        $selectDept = "SELECT e.id, e.first_name, e.last_name,
		e.position, e.salary, e.age, d.dept_no, d.dept_name
		FROM dept d
		INNER JOIN employees e
		ON d.dept_no = e.Dept_no
		ORDER BY e.id";
        $result = $this->dbConn->query($selectDept);
        $deptArray = array();
        if ($result !== false) {
            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
              array_push($deptArray,$row);   
            }
        }
        return $deptArray;
	} //end function listDept()
} // end class api
?>