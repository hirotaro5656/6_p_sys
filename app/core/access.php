<?php
/**
 * 承認（認可、アクセスコントロール）
 * 
 * ooooというユーザはxxxxにアクセスできるかどうか。
 * 
 * 次の2つがあって、
 * ・アクセスを要求しているもの（ARO、ユーザー）
 * ・アクセスコントロールの対象（ACO、このフレームワークでは module など）
 * その組み合わせは許可されるか判断する。
 * 
 * 簡潔に作るなら、ログインIDと、URLやmoduleのパスの2つだけあれば返事ができるようにしておくのがよい。
 * 
 * 複雑な運用ルールはここに持たせていない。
 * （閲覧はできるけど更新はできないなど）
 * 
 * あるユーザーがアクセス可能な対象の一覧を返す仕事などもここでやってよい。
 * （使用可能なメニューの一覧など）
 */
class access
{
	var $aro;
	var $aco;
	var $acos = array();

	function setAro($v)
	{
		$this->aro = $v;
		return $this;
	}

	function setAco($v)
	{
		$this->aco = $v;
		return $this;
	}

	/**
	 * 権限項目取得
	 * 
	 * 利用可能で、私がアクセス可能な権限項目をすべて取得する
	 * ここでは利用不可、アクセス不可ではない権限項目をすべて取得する
	 */
	function getAcos()
	{
		if (!$this->acos) {
			$rows = array();
			if ($this->aro) {
				//管理者対応
				if ($this->aro != 1) {
					$where = "and ((m_authority.m_authority_access_flg = 0) or (t_authority.t_authority_id is not null))";
				}

				$q = "
						select *
						  from m_authority m_authority
					 left join t_authority t_authority 
							on m_authority.m_authority_id = t_authority.t_authority_aco
						   and t_authority.t_authority_aro = '". addslashes($this->aro). "'
						 where m_authority.m_authority_is_status = 0
							". $where. "
						 order by m_authority_sort";
				if ($r = app::$db->no_log_query($q)) {
					while ($row = $r->fetch()) {
						$rows[$row->m_authority_id] = $row;
					}
				}
			}
			$this->acos = $rows;
		}
		return $this->acos;
	}

	/**
	 * 承認
	 * 
	 * 設定による利用可/不可はここで判断する
	 * 運用ルールによる利用可/不可はここでは判断しない（controlでする）
	 */
	function execute()
	{
		$result = false;
		if ($_list = $this->getAcos()) {
			if (is_array($_list)) {
				if (array_key_exists($this->aco, $_list)) {
					$result = true;
				}
			}
		}
		return $result;
	}
}
