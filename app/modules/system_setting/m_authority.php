<?php
class module extends _module
{
	//function _auth() {return true;}
	//function _access() {return true;}

	function execute()
	{
		$this->input();
	}

	function input()
	{
		$rows = array();
		$q = "
				select
					*
				 from
					m_authority
				order by
					substring(m_authority_id, 1, LOCATE('/', m_authority_id)),
					abs(m_authority_sort),
					m_authority_id";

		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		//messages
		if ($this->request["ref"] == "rebuild") {
			$this->view->messages[] = "再構築しました。";
		} else if ($this->request["ref"] == "register") {
			$this->view->messages[] = "登録しました。";
		}

		//response
		$this->view->vars["acos"] = $rows;
		$this->view->html = $this->templateDir. "/input.php";
	}

	function register()
	{
		//input
		$m_authority_id = $this->request["m_authority_id"];
		$m_authority_is_status = $this->request["m_authority_is_status"];
		$m_authority_name = $this->request["m_authority_name"];
		$m_authority_sort = $this->request["m_authority_sort"];
		$m_authority_access_flg = $this->request["m_authority_access_flg"];
		$m_authority_hide_flg = $this->request["m_authority_hide_flg"];
		$m_authority_admin_disp_flg = $this->request["m_authority_admin_disp_flg"];

		//execute
		$sets = array();
		$l = count($m_authority_id);
		for ($i = 0; $i < $l; ++$i) {
			$q = "
					update
							m_authority
					   set
							m_authority_is_status = '". addslashes($m_authority_is_status[$i]). "'
						   ,m_authority_name = '". addslashes($m_authority_name[$i]). "'
						   ,m_authority_sort = '". addslashes($m_authority_sort[$i]). "'
						   ,m_authority_access_flg = '". addslashes($m_authority_access_flg[$i]). "'
						   ,m_authority_hide_flg = '". addslashes($m_authority_hide_flg[$i]). "'
						   ,m_authority_admin_disp_flg = '". addslashes($m_authority_admin_disp_flg[$i]). "'
					  where m_authority_id = '". addslashes($m_authority_id[$i]). "'";
			$this->db->exec($q);
		}

		//response
		$this->view->vars["location"] = $this->moduleId. "?ref=register";
		$this->view->html = "html/redirect.php";
	}
}