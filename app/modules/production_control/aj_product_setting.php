<?php
class module extends _module
{
	function init()
	{

	}

	//リードタイム系入力
	function aj_lead_time_input()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		//次回生産日
		$o->t_production_setting_next_create_date = $this->calc_date($o->t_production_setting_product_complete_date, $o->t_production_setting_product_lead_time, "-");
		//片段作業日
		$o->t_production_setting_katadan_date = $this->calc_date($o->t_production_setting_product_complete_date, $o->t_production_setting_katadan_lead_time, "-");
		//積層作業日
		$o->t_production_setting_sekiso_date = $this->calc_date($o->t_production_setting_product_complete_date, $o->t_production_setting_sekiso_lead_time, "-");
		//カット作業日
		$o->t_production_setting_cut_date = $this->calc_date($o->t_production_setting_product_complete_date, $o->t_production_setting_cut_lead_time, "-");
		//セット作業日
		$o->t_production_setting_set_date = $this->calc_date($o->t_production_setting_product_complete_date, $o->t_production_setting_set_lead_time, "-");

		$m = new mapper_t_production_setting();
		$m->lead_time_update($o);

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}

	//日数計算
	function calc_date($base_date, $lead_time, $fugo)
	{
		list($Y, $m, $d) = explode("-", $base_date);

		//完成日が妥当な場合
		$dt = "";
		if (@checkdate($m, $d, $Y)) {
			//リードタイムが入っていた場合
			if ($lead_time) {
				$_dt = new DateTime($base_date);
				$dt = $_dt->modify($fugo. $lead_time. " days")->format("Y-m-d");
			} elseif (strlen($lead_time)) {
				//0の場合は完成日をセット
				$dt = $base_date;
			}
		}
		return $dt;
	}

	//生産系入力
	function aj_production_input()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		//片段枚数
		$o->t_production_setting_katadan_maisu = cp::katadan_maisu($o->t_production_setting_production_number, $o->m_product_cut_su, $o->m_product_core_su, $o->m_product_standard_sekiso_su);
		//積層ブロック数
		$o->t_production_setting_sekiso_block_su = cp::sekiso_block_su($o->t_production_setting_katadan_maisu, $o->m_product_standard_sekiso_su);
		//カット数
		$o->t_production_setting_cut_su = cp::cut_core_su($o->t_production_setting_production_number, $o->m_product_core_su);

		//準備が整ったのでデータを更新
		$m = new mapper_t_production_setting();
		$m->production_update($o);

		//商品マスタを更新
		$m = new mapper_m_product();
		$m->production_update($o);

		//数字をフォーマット
		$o->t_production_setting_katadan_maisu = html::nf($o->t_production_setting_katadan_maisu);
		$o->t_production_setting_sekiso_block_su = html::nf($o->t_production_setting_sekiso_block_su);

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}

	//片段・積層規格入力
	function aj_standard_kikaku_size_input()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		$m = new mapper_m_product_standard();
		$m->standard_kikaku_size_update($o);

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}

	//一日の上限数入力
	function aj_standard_limit_input()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		$m = new mapper_t_production_day_limit();
		$m->standard_limit_update($o);

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}

	//商品情報を入力
	function aj_product_info_input()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		$m = new mapper_m_product();
		$m->product_info_update($o);

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}
}
