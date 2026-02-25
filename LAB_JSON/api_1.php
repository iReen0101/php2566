<?php
class api
{
	private $dbConn;
	// Constructor - open DB connection
	function __construct()
	{
        $host = "localhost";
        $user = "root";
        $passwd = "";
        $dbname = "hrdb";
        try {
              $this->dbConn = new PDO("mysql:host=$host; dbname=$dbname", $user, $passwd);
              $this->dbConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
              //Read: https://www.php.net/manual/en/pdo.error-handling.php
              //echo "Connected successfully";
        
        } catch(PDOException $e) {
            echo "Connection failed: " . $e->getMessage();			
			die();
        }	}

	//Destructor - close DB connection	 
	function __destruct()
	{
		$this->dbConn = null;
	}

	//Return ARRAY of the list of dept
	function listDept()
	{
        $selectDept = "SELECT dept_no, dept_name FROM dept";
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