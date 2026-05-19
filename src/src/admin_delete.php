<?php
function delete($dir)
{
if(is_dir($dir))
{
    $dirhandle=opendir($dir);
    if(!$dirhandle)
    {
        echo "<div class=\"alert alert-danger alert dismissible\">
                <a class=\"close\" href=\"#\" data-dismiss=\"alert\" aria-label=\"close\">&times;</a>
                <strong></strong>Operation de suppression a echoue. 
            </div>";
        exit();
    }
    while (FALSE!==($file=readdir($dirhandle))) {
        if($file!='.'&& $file!='..')
        {
            if(is_dir($dir.'/'.$file)) delete($file);
            else {
                unlink($dir.'/'.$file);
            }

        }
    }
    closedir($dirhandle);
    rmdir($dir);
}
}
?>