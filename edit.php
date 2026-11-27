<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    include 'connect.php';
    $ID = $_POST['ID'];

    $sql2 = "SELECT * FROM projectss";
    $query2 = mysqli_query($mysql, $sql2);
    $answer = mysqli_fetch_array($query2);
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style-edit.css">
    <title>Редактирование проекта</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Russo+One&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Russo+One&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="header__container">
            <h1><span>Вектор</span>Строй</h1>
            <nav>
                <ul class="header__nav">
                    <li><a class="page-link activity" href="#">Проекты</a></li>
                    <li><a class="page-link" href="#">Ресурсы</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="main__container">
            <div class="project-form-container">
                <h2 class="form-heading">Создание проекта</h2>

                <form class="project-form" action="edit-dop.php" method="POST">
                    <div class="form-group">
                    <label class="form-label" for="project-name">Наименование проекта</label>
                    <input 
                        class="form-input" 
                        type="text" 
                        id="project-name" 
                        name="name"
                        value ="<?php echo $answer['name'] ?>"
                    >
                    </div>
                    <div class="form-group">
                    <label class="form-label" for="project-foreman">Ответственный (прораб)</label>
                    <div class="select-wrapper">
                        <select class="form-select" id="project-foreman" name="foreman_id" required>
                            <option value="" disabled selected hidden>Назначить отвественного</option>
                            <?php
                            $sql = "SELECT full_name, id FROM users";
                            $query = mysqli_query($mysql, $sql);
                            while($result = mysqli_fetch_array($query)){
                                ?>
                                    <option value=<?php echo "{$result['id']}" ?>><?php echo $result['full_name']?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    </div>

                    <div class="form-group">
                    <label class="form-label" for="project-address">Адрес проекта</label>
                    <input 
                        class="form-input" 
                        type="text" 
                        id="project-address" 
                        name="address" 
                        value="<?php echo $answer['address'] ?>"
                    >
                    </div>
                    <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="start-date">Дата начала</label>
                        <input 
                        class="form-input" 
                        type="date" 
                        id="start-date" 
                        name="start_date"
                        value="<?php echo $answer['start_date'] ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="end-date">Дата окончания</label>
                        <input 
                        class="form-input" 
                        type="date" 
                        id="end-date" 
                        name="end_date"
                        value="<?php echo $answer['end_date'] ?>"
                        >
                        <input type="hidden" name="ID_dop" value="<?php echo $ID ?>">
                    </div>
                    </div>

                    <div class="form-actions">
                    <button class="controll-btn" type="submit" href="edit-dop.php" style="color: black;">Изменить проект</button>
                    <button class="controll-btn" type="submit" formaction="edit-del.php" formnovalidate style="color: black;">Удалить</button>
                    <a href="index.php" class="controll-btn back">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer__container">
            <p>©2026 Все права защищены “ООО” ВекторСтрой</p>
            <p><span>+7 (987) 654-32-10</span></p>
        </div> 
    </footer>
</body>
</html>