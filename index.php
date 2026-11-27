<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Проекты</title>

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
                <ul>
                    <li><a class="page-link activity" href="#">Проекты</a></li>
                    <li><a class="page-link" href="#">Ресурсы</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="main__container">
            <section class="DateTable">
                <table>
                <thead>
                    <tr>
                    <th rowspan="2" class="corner-cell"></th>
                    <th colspan="9" class="month-header">Март</th>
                    <th colspan="10" class="month-header month-divider">Апрель</th>
                    </tr>
                    <tr>
                    <th class="day-cell">4</th>
                    <th class="day-cell">7</th>
                    <th class="day-cell">10</th>
                    <th class="day-cell">13</th>
                    <th class="day-cell">16</th>
                    <th class="day-cell">19</th>
                    <th class="day-cell">22</th>
                    <th class="day-cell">25</th>
                    <th class="day-cell">27</th>
                    <th class="day-cell month-divider">4</th>
                    <th class="day-cell">7</th>
                    <th class="day-cell">10</th>
                    <th class="day-cell">13</th>
                    <th class="day-cell">16</th>
                    <th class="day-cell">19</th>
                    <th class="day-cell">22</th>
                    <th class="day-cell">25</th>
                    <th class="day-cell">27</th>
                    <th class="day-cell">30</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                    <td class="project-name">ЖК "Сапфир"</td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active month-divider"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    </tr>
                    <tr>
                    <td class="project-name">ТЦ "Земля"</td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active month-divider"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot active"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    <td class="slot"></td>
                    </tr>
                </tbody>
                </table>
            </section>

            <section class="ControllProjects">
                <div class="controllProjects__block">
                    <h2>Управление проектами</h2>
                    <div class="btn__container">
                        <a class="controll-btn" href="/create.php">+ создать</a>
                    </div>
                    <div class="collection__btn">
                        <ul class="projects-list">
                            <?php
                            include 'connect.php';
                            $sql = "SELECT name, id FROM projectss";
                            $query = mysqli_query($mysql, $sql);
                            while($result = mysqli_fetch_array($query)){?>
                            <li class="project-item">
                                <span class="project-title"><?echo "{$result['name']}" ?></span>
                                <form action="edit.php" method="post"><input type="hidden" name="ID" value="<?echo $result['id']; ?>"><button class="controll-btn" type="submit" href="edit.php" style="color: black;">редактировать</button></form>
                            </li><?
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </section>

            <section class="report__container">
                <section class="report-section">
                    <h2>Анализ и отчет</h2>
                    <div class="otchet_content">
                        <form class="form" action="" method="post">
                            <select class="input" name="period" id="periodid">
                                <option value="" selected disabled hidden><span class="option-value">Период</span></option>
                                <option value="April">Апрель</option>
                                <option value="May">Май</option>
                            </select>
                            <select class="input" name="project" id="projectid">
                                <option value="" selected disabled hidden><span class="option-value">Проект</span></option>
                                <?php 
                                $kek_sql = "SELECT name, id FROM projectss";
                                $kek_query = mysqli_query($mysql, $kek_sql);
                                while($result1 = mysqli_fetch_array($kek_query)){?>
                                    <option value="<?php echo $result1['id'] ?>"><?php echo $result1['name'];?></option>
                                <?php
                                }
                                ?>
                            </select>
                            <input class="btn-submit" type="submit" value="Выбрать">
                        </form>
                        <div class="report-results">
                            <div class="progress-bar">
                                <span>Общий прогресс:</span>
                                <span><?php 
                                        if(isset($_POST['project'])){
                                            $number = (int)$_POST['project'];
                                            $sqqql = "SELECT volume_fact FROM tasks WHERE project_id = $number";
                                            $queryyy = mysqli_query($mysql, $sqqql);
                                            $count = 0;
                                            $sum = 0;
                                            while($resulttt = mysqli_fetch_array($queryyy)){
                                                $count++;
                                                $sum += $resulttt['volume_fact']*10;
                                            }
                                            if($count!=0){echo $sum/$count;};
                                        }else{
                                            echo "95";
                                        }
                                ?>%</span>
                            </div>

                            <table class="report-table">
                                <thead>
                                    <tr>
                                        <th><span>Вид работы</span></th>
                                        <th><span>План</span></th>
                                        <th><span>Статус</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if(isset($_POST['project'])){
                                            $number = (int)$_POST['project'];
                                            $sqqql = "SELECT * FROM tasks WHERE project_id = $number";
                                            $queryyy = mysqli_query($mysql, $sqqql);
                                            while($resulttt = mysqli_fetch_array($queryyy)){?>
                                                <tr>
                                                    <td><?php echo $resulttt['name'] ?></td>
                                                    <td><?php echo $resulttt['volume_fact']*10 ?>%</td>
                                                    <td>[<?php echo $resulttt['satus'] ?>]</td>
                                                </tr>
                                            <?php
                                            }
                                        }
                                    ?> 
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </section>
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