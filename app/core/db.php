<?php
class db extends PDO
{
	function query($q)
	{
		$r = parent::query($q);
		$this->db_log($q, $r);
		return $r;
	}

	function exec($q)
	{
		$r = parent::exec($q);
		$this->db_log($q, $r);
		return $r;
	}

	function no_log_query($q)
	{
		$r = parent::query($q);
		return $r;
	}

	function no_log_exec($q)
	{
		$r = parent::exec($q);
		return $r;
	}

	function db_log($q, $r)
	{
		$s  = "/* DB---------------------------------------------------------------------------------------------------------*/\n";
		$s .= "/* ". date("Y-m-d H:i:s"). " */\n";
		$s .= $q. "\n";
		$s .= "\n";
		$s .= "/* [". var_export($this->errorInfo(), 1). "] */\n\n";

		log::w($reqest_log. $s, date("Ymd-H"). ".sql");
	}
}
