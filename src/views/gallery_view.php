<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Miniatures gallery</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../static/style.css">
</head>
<body>
    <form method='post'>
        <?php
            if(isset($model['miniatures']) && count($model['miniatures'])>0  && count($model['errors'])===0)
                include '../components/gallery_component.php';
            
            if(isset($model['errors']) && count($model['errors'])>0)
                echo implode("<br>", $model['errors']);

            if(isset($model['feedback']) && count($model['feedback']) > 0)
                echo implode("<br>",$model['feedback']);
        ?>
        
        <input class="btn btn-primary" type="submit" value="Zatwierdź zmiany"/>
        <br/>

        <ul class="pagination">
            <?php
                $max_pages = get_max_pages($model['miniatures_count'], $model['rozmiar']);
                for( $i = 1; $i <= $max_pages; $i++)
                {
                    if($i === $model['strona'])
                        echo "<li class='active'><a href='?strona=$i'>$i</a></li>";
                    else
                        echo "<li><a href='?strona=$i'>$i</a></li>";
                }
            ?>
        </ul>
        <ul class="pager">
            <li><a href="?next=<">Previous</a></li>
            <li><a href="?next=>">Next</a></li>
        </ul>
    </form>
</body>
</html>