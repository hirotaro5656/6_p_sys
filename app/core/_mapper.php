<?php
class _mapper
{
	var $db;
	var $tableKey;
	var $order = array();
	var $errors = array();
	var $warnings = array();
	var $messages = array();
	var $searchCondition = array();

	function __construct()
	{
		$this->db = app::$db;
	}

	/**
	 * 1件取得
	 */
	function find($id) {}

	/**
	 * 複数件取得
	 * 
	 * @todo return [検索結果の配列, 総件数] などしたい
	 */
	function search($condition)
	{
		$this->searchCondition = $condition;
		$this->searchCondition["order"] = isset($this->order[$condition["order"]]) ? $this->order[$condition["order"]] : $this->order[0];
		$this->searchCondition["limit"] = ((int)$condition["limit"] > 0) ? (int)$condition["limit"] : 50;
		$this->searchCondition["offset"] = ((int)$condition["offset"] > 0) ? (int)$condition["offset"] : 0;
	}

	/**
	 * DB登録
	 * 
	 * キーがあればupdate、キーがなければinsert
	 */
	function register($o)
	{
		return $o->{$this->tableKey} ? $this->update($o) : $this->insert($o);
	}

	function insert($o) {}

	function update($o) {}

	function del($o) {}
}
