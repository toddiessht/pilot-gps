<?php require_once 'cron.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <title>Document</title>
</head>

<body>
    <header>
        <div class="header-wrapper">
            <div class="container">
                <div class="header__container">
                    <img src="/images/logo.svg" alt="">
                    <div class="menu-items">
                        <span class="menu-item">Products</span>
                        <span class="menu-item">Solutions</span>
                        <span class="menu-item">Blog & Resources</span>
                        <span class="menu-item">Partners’ & Clients’</span>
                        <span class="menu-item">Company</span>
                    </div>
                    <div class="nav-wrapper">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M17 10.5C17 11.9344 16.5344 13.2594 15.75 14.3344L19.7063 18.2937C20.0969 18.6844 20.0969 19.3188 19.7063 19.7094C19.3156 20.1 18.6812 20.1 18.2906 19.7094L14.3344 15.75C13.2594 16.5375 11.9344 17 10.5 17C6.90937 17 4 14.0906 4 10.5C4 6.90937 6.90937 4 10.5 4C14.0906 4 17 6.90937 17 10.5ZM10.5 15C11.0909 15 11.6761 14.8836 12.2221 14.6575C12.768 14.4313 13.2641 14.0998 13.682 13.682C14.0998 13.2641 14.4313 12.768 14.6575 12.2221C14.8836 11.6761 15 11.0909 15 10.5C15 9.90905 14.8836 9.32389 14.6575 8.77792C14.4313 8.23196 14.0998 7.73588 13.682 7.31802C13.2641 6.90016 12.768 6.56869 12.2221 6.34254C11.6761 6.1164 11.0909 6 10.5 6C9.90905 6 9.32389 6.1164 8.77792 6.34254C8.23196 6.56869 7.73588 6.90016 7.31802 7.31802C6.90016 7.73588 6.56869 8.23196 6.34254 8.77792C6.1164 9.32389 6 9.90905 6 10.5C6 11.0909 6.1164 11.6761 6.34254 12.2221C6.56869 12.768 6.90016 13.2641 7.31802 13.682C7.73588 14.0998 8.23196 14.4313 8.77792 14.6575C9.32389 14.8836 9.90905 15 10.5 15Z"
                                fill="#334155" />
                        </svg>
                        <span>Equipment</span>
                        <span>Contact us</span>
                        <span><svg width="12" height="7" viewBox="0 0 12 7" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M5.24674 6.42383C5.57227 6.74935 6.10091 6.74935 6.42643 6.42383L11.4264 1.42383C11.752 1.09831 11.752 0.569661 11.4264 0.244141C11.1009 -0.0813802 10.5723 -0.0813802 10.2467 0.244141L5.83529 4.6556L1.42383 0.246745C1.09831 -0.0787763 0.569661 -0.0787763 0.244141 0.246745C-0.0813802 0.572265 -0.0813802 1.10091 0.244141 1.42643L5.24414 6.42643L5.24674 6.42383Z"
                                    fill="#334155" />
                            </svg>EN</span>
                        <span class="blue-btn">Demo</span>
                    </div>
                </div>
            </div>
        </div>

    </header>
    <main>
        <div class="container">
            <div class="video-solutions__wrapper">
                <div class="video-solutions__item item1">
                    <div class="swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide video-solutions">
                                <div class="video-solutions__block">
                                    <span class="subtitle">Manage Smartly</span>
                                    <h1>Video Solutions</h1>
                                    <span class="percent__text">We provide comprehensive solutions for all challenges
                                        related to video
                                        surveillance by
                                        directly integrating equipment for video recording into your fleet management
                                        system.</span>
                                    <span class="blue-btn">Contact us</span>
                                </div>
                                <div class="video-solutions__block">
                                    <div class="video-container">
                                        <div class="video-thumbnail" onclick="openOnYouTube()">
                                            <img src="/images/laptop.png" alt="Video thumbnail">
                                            <div class="play-button"><svg style="padding-right: 5px;" width="28"
                                                    height="20" viewBox="0 0 28 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M27.4145 3.12324C27.0919 1.89323 26.1445 0.926623 24.939 0.597366C22.7564 1.78814e-07 14 0 14 0C14 0 5.24366 1.78814e-07 3.06091 0.597366C1.85545 0.926623 0.908133 1.89323 0.585446 3.12324C1.78814e-07 5.35042 0 10 0 10C0 10 1.78814e-07 14.6496 0.585446 16.8768C0.908133 18.1068 1.85545 19.0734 3.06091 19.4026C5.24366 20 14 20 14 20C14 20 22.7564 20 24.939 19.4026C26.1445 19.0734 27.0919 18.1068 27.4145 16.8768C28 14.6496 28 10 28 10C28 10 27.9976 5.35042 27.4145 3.12324Z"
                                                        fill="white" />
                                                    <path d="M11.1973 14.2854L18.4716 10.0004L11.1973 5.71533V14.2854Z"
                                                        fill="#FF0000" />
                                                </svg>Смотреть видео</div>
                                        </div>

                                        <div id="playerContainer" style="display: none;">
                                            <div id="player"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="swiper-slide video-solutions">
                                <div class="video-solutions__block">
                                    <span class="subtitle">Manage Smartly</span>
                                    <h1>Video Solutions</h1>
                                    <span class="percent__text">We provide comprehensive solutions for all challenges
                                        related to video
                                        surveillance by
                                        directly integrating equipment for video recording into your fleet management
                                        system.</span>
                                    <span class="blue-btn">Contact us</span>
                                </div>
                                <div class="video-solutions__block">
                                    <div class="video-container">
                                        <div class="video-thumbnail" onclick="openOnYouTube()">
                                            <img src="/images/laptop.png" alt="Video thumbnail">
                                            <div class="play-button"><svg style="padding-right: 5px;" width="28"
                                                    height="20" viewBox="0 0 28 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M27.4145 3.12324C27.0919 1.89323 26.1445 0.926623 24.939 0.597366C22.7564 1.78814e-07 14 0 14 0C14 0 5.24366 1.78814e-07 3.06091 0.597366C1.85545 0.926623 0.908133 1.89323 0.585446 3.12324C1.78814e-07 5.35042 0 10 0 10C0 10 1.78814e-07 14.6496 0.585446 16.8768C0.908133 18.1068 1.85545 19.0734 3.06091 19.4026C5.24366 20 14 20 14 20C14 20 22.7564 20 24.939 19.4026C26.1445 19.0734 27.0919 18.1068 27.4145 16.8768C28 14.6496 28 10 28 10C28 10 27.9976 5.35042 27.4145 3.12324Z"
                                                        fill="white" />
                                                    <path d="M11.1973 14.2854L18.4716 10.0004L11.1973 5.71533V14.2854Z"
                                                        fill="#FF0000" />
                                                </svg>Смотреть видео</div>
                                        </div>

                                        <div id="playerContainer" style="display: none;">
                                            <div id="player"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="swiper-button-prev swiper-button-prev-new"></div>
                        <div class="swiper-button-next swiper-button-next-new"></div>
                        <div class="swiper-pagination"></div>
                    </div>

                </div>
                <div class="video-solutions__item item2">
                    <span class="percent">+25%</span>
                    <span class="percent__text">Click for more information about cash back opportunity from your FIRST
                        deposit*</span>
                    <span class="learn-more">Learn more</span>
                    <div class="img-wrapper">
                        <span class="ellipse-text">Cash<br>back</span>
                        <img class="ellipse-img" src="/images/blue-ball.png" alt="">
                        <img class="car-img" src="/images/car.png" alt="">
                    </div>
                </div>
                <div class="video-solutions__item item3">
                    <span class="bold-text">One platfom for optimal result:</span>
                    <span class="percent__text">increase the efficiency and safety of your fleet with different PILOT
                        modules</span>
                    <span class="learn-more">Learn more</span>
                    <div class="img-wrapper">
                        <img class="balls-img" src="/images/balls.png" alt="">
                        <img class="white-img" src="/images/white.png" alt="">
                    </div>
                </div>

                <div class="video-solutions__item item4">
                    <h2>Состояние датчиков <?= $obj['vehiclenumber'] ?? 'TSLD-40' ?></h2>
                    <?php if ($obj): ?>
                        <div class="data-wrapper">
                            <div class="info-block">
                                <p>Информация об объекте:</p>
                                <span>Номер: <?= htmlspecialchars($obj['vehiclenumber']) ?></span>
                                <span>Тип: <?= htmlspecialchars($obj['type']) ?></span>
                                <span>IMEI: <?= htmlspecialchars($obj['imei']) ?></span>
                                <span>Пробег: <?= number_format($obj['current_mileage'], 0, '', ' ') ?> км</span>
                                <span>Время обновления:
                                    <?= isset($obj['status']['unixtimestamp']) ? date('d.m.Y H:i:s', $obj['status']['unixtimestamp']) : '—' ?></span>
                            </div>
                            <div class="info-block">
                                <p>Текущее местоположение:</p>
                                <span>Координаты: <?= $obj['status']['lat'] ?? '—' ?>,
                                    <?= $obj['status']['lon'] ?? '—' ?></span>
                                <span>Скорость: <?= $obj['status']['speed'] ?? 0 ?> км/ч</span>
                                <span>Спутники: <?= $obj['status']['satsinview'] ?? 0 ?></span>
                                <?php if (!empty($obj['status']['lat'])): ?>
                                    <a class="blue-btn"
                                        href="https://www.google.com/maps?q=<?= $obj['status']['lat'] ?>,<?= $obj['status']['lon'] ?>"
                                        target="_blank">
                                        Открыть на Google Картах
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (!empty($obj['status']['sensors_status'])): ?>
                            <p>Состояние датчиков:</p>
                            <table>
                                <tr>
                                    <th>Датчик</th>
                                    <th>Значение</th>
                                    <th>Последнее изменение</th>
                                </tr>
                                <?php foreach ($obj['status']['sensors_status'] as $sensor): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($sensor['name']) ?></td>
                                        <td><?= htmlspecialchars($sensor['hum_value'] ?? $sensor['raw_value'] ?? '—') ?></td>
                                        <td><?= isset($sensor['change_ts']) ? date('d.m.Y H:i:s', $sensor['change_ts']) : '—' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        <?php endif; ?>
                    <?php else: ?>
                        <div>Не удалось получить данные с API</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper('.swiper', {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev'
            }
        });
    </script>
    <script>
        function openOnYouTube() {
            window.open('https://www.youtube.com/watch?v=xqlR1dF64nE', '_blank');
        }
    </script>

</body>

</html>