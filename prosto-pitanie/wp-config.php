<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать файл в "wp-config.php"
 * и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки базы данных
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Параметры базы данных: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'prosto_pitanie_db' );

/** Имя пользователя базы данных */
define( 'DB_USER', 'root' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', '' );

/** Имя сервера базы данных */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу. Можно сгенерировать их с помощью
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}.
 *
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными.
 * Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         ';/8vBQkZ2jCnY5w4xPls,]H}$H%E*L;JmW{w$g&}NB(mzo;~!H0i#5(Gi J2aN.u' );
define( 'SECURE_AUTH_KEY',  ')KbVzyLic#6TnP.o]l?2j}5!6TU7n:wPn?R8@E#>ojNDc:-1a8l,jqZsUL3,:xh&' );
define( 'LOGGED_IN_KEY',    ' NMupKjjaU532ZbV4K*_.q^&S=3tfck9 o@&eHP?Cm4xuS^$%dT,Uo Mj<TOYf*7' );
define( 'NONCE_KEY',        '$ogtDg:r#ORh_ ]fT>LxSd7f)`tnQ5j={%`dLr9~7S >#Z9sY)M2I;Qr.b_mrJeP' );
define( 'AUTH_SALT',        '&O+My.&n?KboD7+xJ%k;(8}NBS6w~H8>T55 v9:B5j/dE^^gmK(YrBPB[75[Jy>D' );
define( 'SECURE_AUTH_SALT', '+(N$n4,{-ETXlgO;UXg562<P-[7g5 ULV5?C+Ik&x<kj_AqT@Z`pJhC%W3hV!=QE' );
define( 'LOGGED_IN_SALT',   'b;}So]MO$u*Uj;}sp$bk*DN)_HM]Kua/DWCL1{23qO[avKBBX]#|#>/JVY#%8?wI' );
define( 'NONCE_SALT',       'q;Ban[M]v6EVVBq!3/vx((QsvGA#IuOusLHt9]/0lG#@rMc^!n_JQ1qD:Gg>r-ec' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 *
 * В процессе установки указанный префикс добавляется к именам таблиц базы данных.
 * Если изменить это значение после установки WordPress, то сайт снова перейдёт
 * в режим установки.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
