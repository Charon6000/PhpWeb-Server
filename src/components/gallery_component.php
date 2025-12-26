<form method='post'>
    <?php echo "Strona " . $model['strona'] . "Rozmiar: " . $model['rozmiar'] . "<br/>"; ?>
    <table>
        <tr>
            <?php foreach($model['miniatures'] as $i => $miniature) { ?>
                <th>
                    <a href="static/images/<?= $miniature['filename'] ?>">
                        <img class="img-rounded" src='static/miniatures/<?= $miniature['filename']; ?>'/>
                    </a>
                    <br/>
                    <b><?php echo $miniature['title'] . " - " . $miniature['author'] ?></b>
                    <br/>
                    <input type='checkbox' name='showed[<?= $miniature['_id'] ?>]' value='<?= $miniature['showed'] === 'on' ? 'on' : 'off' ?>' <?= $miniature['showed'] === 'on' ? 'checked' : '' ?>/>
                </th>
            <?php } ?>
        </tr>
    </table>
    <input type="submit" value="Zatwierdź zmiany"/>
    <br/>
    <input name="next" value="<" type="submit"/>
    <input name="next" value=">" type="submit"/>
</form>