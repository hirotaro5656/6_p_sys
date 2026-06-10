<?php
class mapper_t_weekly_work_performance extends _mapper
{
	function __construct()
	{
		parent::__construct();
	}

	function find_list($id)
	{
		$q = "
				select
						*
				  from t_weekly_work_performance a

				 where a.t_weekly_work_performance_plan_h_id = ". $id;
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		return $rows;
	}
}
