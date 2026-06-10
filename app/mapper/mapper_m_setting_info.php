<?php
class mapper_m_setting_info extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "m_setting_info";
		$this->tableKey = "m_setting_info_id";
		$this->order = array(
				 0 => "m_setting_info.m_setting_info_disp_sort"
			);
	}

	function search($condition)
	{
		parent::search($condition);
		$c = $this->searchCondition;

		//検索
		$q = "
			   select SQL_CALC_FOUND_ROWS
					  *
				 from ". $this->tableName. "
				where m_setting_info_disp = '1'
				order by
					". $c['order'];

		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		//総件数
		if ($r = $this->db->no_log_query("select found_rows()")) {
			$this->search_count = $r->fetchColumn(0);
		}

		return $rows;
	}

	function setting_update($m_setting_info_id, $m_setting_info_value)
	{
		//トランザクション開始
		$this->db->exec("begin");

		foreach ($m_setting_info_id as $k => $key) {
			$q = "
				   update ". $this->tableName. "
					  set m_setting_info_value = '". addslashes($m_setting_info_value[$k]). "'
					where ". $this->tableKey. " = '". addslashes($m_setting_info_id[$k]). "'";

			$this->db->exec($q);
			if ($this->db->errorCode() != '00000') {
				//ロールバック
				$this->db->exec("rollback");
				$this->errors[] = '更新に失敗しました。';
				return false;
			}
		}

		//コミット
		$this->db->exec("commit");
		$this->messages[] = '更新しました。';
		return true;
	}

	function verify($m_setting_info_value)
	{
		//設定情報はすべて必須入力
		foreach ($m_setting_info_value as $k => $v) {
			if ($v == "") {
				$this->errors[] = "未入力の項目があります。";
				break;
			}
		}
		return !$this->errors;
	}
}
