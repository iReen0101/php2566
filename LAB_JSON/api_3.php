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
	function listDept($getDept)
	{
        $selectDept = "SELECT dept_no, dept_name FROM dept WHERE dept_no = :pdept";
		$stmt = $this->dbConn->prepare($selectDept);
		$stmt->bindParam(':pdept', $getDept);
		$stmt->execute();		
		
        $deptArray = array();
		//$deptArray = $stmt->fetchAll();

        if ($stmt !== false) {
            while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
              array_push($deptArray,$row);   
            }
        }
        return $deptArray;
	} //end function listDept()
} // end class api
?>