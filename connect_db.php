<?php

 // this will avoid mysql_connect() deprecation error.
 error_reporting( ~E_DEPRECATED & ~E_NOTICE );
 
 
 define("db_server","localhost");
define("db_user","root");
define("db_pass","");
define("db_name","gcvs_db_success");
$conn=mysql_connect(db_server,db_user,db_pass);
 $dbcon = mysql_select_db(db_name);
 
 if ( !$conn ) {
  die("Connection failed : " . mysql_error());
 }
 
 if ( !$dbcon ) {
  die("Database Connection failed : " . mysql_error());
 }
?>