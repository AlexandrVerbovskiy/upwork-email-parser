<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScrappingEmails extends Model
{
    protected $table = 'scrapping_emails';

    protected $primaryKey = 'id';

    protected $fillable = [
        'email',
        'refresh_token',
        'access_token',
    ];

    public static function updateTokensByEmail($email, $refreshToken, $accessToken)
    {
        self::where("email", $email)
            ->update(["email" => $email, "refresh_token" => $refreshToken, "access_token" => $accessToken]);
    }

    public static function getByEmail($email)
    {
        return self::where(["email" => $email])->first();
    }

    public static function createByEmail($email)
    {
        if(!self::getByEmail($email)) {
            return self::insertGetId(["email" => $email]);
        }
    }

    public static function setAccessTokenByEmail($email, $accessToken)
    {
        self::where("email", $email)
            ->update(["access_token" => $accessToken]);
    }

    public static function deleteById($id)
    {
        self::where(["id" => $id])->delete();
    }

    public static function getList(){
        return self::orderBy("id", "desc")->get();
    }
}
