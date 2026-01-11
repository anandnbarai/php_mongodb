<?php

class db_class
{

    function saveGroup($Data = array())
    {
        $query = $GLOBALS['c1']->insertOne([
            'iPersonId' => $this->perIdIncrement(),
            'fname' => $Data['fname'] ?? '',
            'lname' => $Data['lname'] ?? '',
            'dCreatedDate' => $this->curTimedate(),
            'eStatus' => 'y'
        ]);

        return $this->getLastPersonId();
    }

    function getPersonDataById($iPersonId)
    {
        $filter = ['iPersonId' => (int) $iPersonId];

        $document = $GLOBALS['c1']->findOne($filter);
        if ($document) {
            return $document;
        } else {
            return null;
        }
    }

    function updateGroup($Data = array())
    {

        $updateResult = $GLOBALS['c1']->updateOne(
            ['iPersonId' => (int) $Data['iPersonId']],
            [
                '$set' =>
                    [
                        'fname' => $Data['fname'],
                        'lname' => $Data['lname'],
                        'dUpdatedDate' => $this->curTimedate()
                    ]
            ]
        );

        if ($updateResult->getModifiedCount() > 0) {
            $_SESSION['action'] = 'Person has been updated Successfully!';
            $_SESSION['display'] = 1;
            return header('Location:./');
        } else {
            echo "Error!";
        }
    }

    function curTimedate()
    {
        date_default_timezone_set('Asia/Kolkata');
        return date("Y-m-d H:i:s");
    }

    function convertDateTime($date, $format = 'd/m/Y, h:i A')
	{
		if (intval($date) > 0) {
			return date($format, strtotime($date));
		} else {
			return "";
		}
	}

    function perIdIncrement()
    {

        $iPersonId = $this->getLastPersonId();

        $iPersonId += 1;

        return (int) $iPersonId;
    }

    function getLastPersonId()
    {

        $document = $GLOBALS['c1']->findOne(
            [],
            [
                'sort' => ['iPersonId' => -1],
                'projection' => ['iPersonId' => 1]
            ]
        );

        $iPersonId = $document['iPersonId'] ?? 0; 
    
        return $iPersonId;
    }
}

function print_pre($arr)
{
    echo '<br><pre>';
    print_r($arr);
    echo '<br></pre>';
}