<?php

class LogManager
{
    private static function preData($data)
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    private static function postData($link1, $id, $table)
    {
        $id = (int)$id;

        $sql = "SELECT * FROM `$table` WHERE id = $id";
        $result = mysqli_query($link1, $sql);

        if (!$result) {
            throw new Exception(mysqli_error($link1));
        }

        $row = mysqli_fetch_assoc($result);

        return json_encode($row, JSON_UNESCAPED_UNICODE);
    }

    public static function log($link1, $userid, $refno, $activitytype, $actionTaken, $userIP, $preData = [])
    {
        $predata = mysqli_real_escape_string($link1, LogManager::preData($preData));
        $postdata=json_encode([],true);

        $sql = "INSERT INTO daily_activities
                (userid, ref_no, activity_type, action_taken,
                 update_on, system_ip, predata, postdata)
                VALUES
                (
                    '$userid',
                    '$refno',
                    '$activitytype',
                    '$actionTaken',
                    NOW(),
                    '$userIP',
                    '$predata',
                    '$postdata'
                )";
        return mysqli_query($link1, $sql);
    }

    public static function logTrack($link1, $userid, $referenceno, $activitytype, $actionTaken, $userIP, $recordId, $table, $preData) {

        $predata = mysqli_real_escape_string($link1, LogManager::preData($preData));
        $postdata = mysqli_real_escape_string($link1, LogManager::postData($link1, $recordId, $table));

        $sql = "INSERT INTO daily_activities
                (userid, ref_no, activity_type, action_taken, update_on, system_ip, predata, postdata,update_date,update_time)
                VALUES
                ( '$userid', '$referenceno', '$activitytype', '$actionTaken', NOW(), '$userIP', '$predata',
                    '$postdata', 'current_timestamp()', Now() )";

        return mysqli_query($link1, $sql);
    }
}