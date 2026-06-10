<?php
/**
 * 認証
 * 
 * 「私はooooである」という主張を確認するもの
 * 認証された場合、認証係が管理しているユーザ情報を渡すことができる
 * 認証処理が終わったら、認証係はいちいちさっきの人のことなど覚えていないこと
 * ちなみに認証済みであればセッションがユーザ情報を保持している
 */
class auth
{
	/**
	 * 認証
	 * 
	 * アカウントとパスワードで認証されれば、ユーザの情報を返す
	 * 認証されなければ空の配列を返す
	 * 
	 * @param string $account
	 * @param string $password
	 * @return array $userData
	 */
	static function execute($account, $password, $db)
	{
		$user = new stdClass();
		$q = "
				select *
				  from m_user 
				 where m_user.m_user_account = '". addslashes($account). "'
				   and binary m_user.m_user_password = '". addslashes($password). "'
				   and m_user.m_user_account != ''
				   and m_user.m_user_password != ''
				   and m_user.m_user_status = '1'";

		if ($r = $db->query($q)) {
			if ($row = $r->fetch()) {
				$user = $row;
			}
		}
		return $user;
	}
}
