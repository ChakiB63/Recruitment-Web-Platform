<?php
function verifi($row)
{
    $entre=date_create($_REQUEST['date']);
    $sorti=date_create();
    $diff=date_diff($sorti,$entre)->format("%R%a days");
    $dif=(integer)$diff;
    if ($dif>365*$row['a_max'] || $dif<365*$row['a_min']) 
    {
        /////
        require("offres.php");
        exit();
    }
}

function offre($x)
{
    $entre=date_create($x);
    $sorti=date_create();
    $diff=date_diff($sorti,$entre)->format("%R%a");
    $dif=(integer)$diff;
    return $dif;
}

function compare($debut,$fin)
{
    $x=date_create($debut);
    $y=date_create($fin);
    $diff=date_diff($x,$y)->format("%R%a ");
    $dif=(integer)$diff;
    return $dif;
}
?>