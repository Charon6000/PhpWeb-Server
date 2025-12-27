<form method='post'>
    <table class="table table-borderless">
        <tr>
            <!-- Wyświetl miniatury wyszukiwania -->
            <?php for($i=0; $i<count($model['miniatures']); $i++) { 

                if($i % 5 === 0 && $i !== 0) { 
                    echo "</tr><tr>";
                }
            ?>
                <th class="text-center align-middle">
                    <a href="static/images/<?= $model['miniatures'][$i]['filename'] ?>">
                        <img 
                        class="img-fluid img-rounded"
                        src='static/miniatures/<?= $model['miniatures'][$i]['filename']; ?>'
                        />
                    </a>
                    <br/>
                        <div class="card-title-container">
                            <h4 class="card-title">
                                <?= $model['miniatures'][$i]['title'] ?> - <?= $model['miniatures'][$i]['author'] ?>
                            </h4>
                        </div>
                    <br/>
                    <input class="form-check-input"
                        type='checkbox'
                        name='delete[<?= $model['miniatures'][$i]['_id'] ?>]'
                        value='<?= $model['miniatures'][$i]['showed'] === 'on' ? 'on' : 'off' ?>'
                        <?= $model['miniatures'][$i]['showed'] === 'on' ? 'checked' : '' ?>
                    />
                    <input class="number-input form-control numerek"
                        type='number'
                        name='count[<?= $model['miniatures'][$i]['_id'] ?>]'
                        value='<?= $model['miniatures'][$i]['count']; ?>'
                    />
                </th>
            <?php } ?>
        </tr>
    </table>
    <input class="btn btn-primary" type="submit" value="Zatwierdź zmiany"/>
    
</form>