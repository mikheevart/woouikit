<footer class="uk-section uk-section-secondary uk-section-small uk-margin-large-top">
    <div class="uk-container">
        
        <div class="uk-grid-medium uk-child-width-1-4@m uk-child-width-1-2@s" uk-grid>
            
            <!-- Колонка 1: Информация -->
            <div>
                <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-1' ); ?>
                <?php else : ?>
                    <h4 class="uk-h5 uk-text-bold uk-margin-small-bottom">Информация</h4>
                    <ul class="uk-list uk-list-collapse uk-text-small">
                        <li><a href="#">О нас</a></li>
                        <li><a href="#">Доставка и оплата</a></li>
                        <li><a href="#">Политика конфиденциальности</a></li>
                        <li><a href="#">Условия соглашения</a></li>
                        <li><a href="/feedback">Связаться с нами</a></li>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Колонка 2: Служба поддержки -->
            <div>
                <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-2' ); ?>
                <?php else : ?>
                    <h4 class="uk-h5 uk-text-bold uk-margin-small-bottom">Служба поддержки</h4>
                    <ul class="uk-list uk-list-collapse uk-text-small">
                        <li><a href="#">Связаться с нами</a></li>
                        <li><a href="#">Возврат товара</a></li>
                        <li><a href="#">Карта сайта</a></li>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Колонка 3: Дополнительно -->
            <div>
                <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-3' ); ?>
                <?php else : ?>
                    <h4 class="uk-h5 uk-text-bold uk-margin-small-bottom">Дополнительно</h4>
                    <ul class="uk-list uk-list-collapse uk-text-small">
                        <li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Каталог товаров</a></li>
                        <li><a href="#">Подарочные сертификаты</a></li>
                        <li><a href="#">Акции и скидки</a></li>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Колонка 4: Личный кабинет -->
            <div>
                <?php if ( is_active_sidebar( 'footer-4' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-4' ); ?>
                <?php else : ?>
                    <h4 class="uk-h5 uk-text-bold uk-margin-small-bottom">Личный кабинет</h4>
                    <ul class="uk-list uk-list-collapse uk-text-small">
                        <li><a href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>">Личный кабинет</a></li>
                        <li><a href="<?php echo esc_url( wc_get_endpoint_url( 'orders', '', get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ) ); ?>">История заказов</a></li>
                        <li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>">Корзина</a></li>
                        <li><a href="<?php echo esc_url( wc_get_checkout_url() ); ?>">Оформление заказа</a></li>
                    </ul>
                <?php endif; ?>
            </div>

        </div>

        <hr class="uk-margin-medium-top uk-margin-small-bottom">

        <!-- Копирайт -->
        <div class="uk-flex uk-flex-between uk-flex-middle uk-flex-wrap uk-text-small uk-text-muted">
            <div>
                <?php bloginfo( 'name' ); ?> &copy; <?php echo date( 'Y' ); ?>. Все права защищены.
            </div>
            <div>
                Работает на WordPress + UIkit 3
            </div>
        </div>

    </div>
</footer>
<!-- Модальное окно для Избранного и Сравнения -->
<div id="wc-list-modal" class="uk-modal-container" uk-modal>
    <div class="uk-modal-dialog uk-modal-body">
        <button class="uk-modal-close-default" type="button" uk-close></button>
        <h3 id="wc-list-modal-title" class="uk-modal-title">Список</h3>
        <div id="wc-list-modal-content">
            <div class="uk-text-center uk-padding"><div uk-spinner="ratio: 1.5"></div></div>
        </div>
    </div>
</div>

<script>
jQuery(function($) {
    const ajaxUrl = '<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>';

    function getList(type) {
        try {
            return JSON.parse(localStorage.getItem('uikit_wc_' + type)) || [];
        } catch (e) {
            return [];
        }
    }

    function saveList(type, list) {
        localStorage.setItem('uikit_wc_' + type, JSON.stringify(list));
        updateUI();
    }

    function updateUI() {
        const wishlist = getList('wishlist');
        const compare = getList('compare');

        $('#wishlist-count').text(wishlist.length);
        $('#compare-count').text(compare.length);

        $('.js-toggle-wc-list').each(function() {
            const type = $(this).data('type');
            const id = parseInt($(this).data('id'));
            const list = type === 'wishlist' ? wishlist : compare;

            if (list.includes(id)) {
                $(this).addClass('uk-button-danger').removeClass('uk-button-default');
            } else {
                $(this).removeClass('uk-button-danger').addClass('uk-button-default');
            }
        });
    }

    // Клик по кнопке "В закладки" или "Сравнить"
    $(document).on('click', '.js-toggle-wc-list', function() {
        const type = $(this).data('type');
        const id = parseInt($(this).data('id'));
        let list = getList(type);
        const label = type === 'wishlist' ? 'закладки' : 'сравнение';

        if (list.includes(id)) {
            list = list.filter(item => item !== id);
            UIkit.notification({ message: 'Товар удалён из списка (' + label + ')', status: 'warning', pos: 'top-right', timeout: 2500 });
        } else {
            list.push(id);
            UIkit.notification({ message: 'Товар добавлен в ' + label + '!', status: 'success', pos: 'top-right', timeout: 2500 });
        }

        saveList(type, list);
    });

    // Открытие модального окна из шапки
    $(document).on('click', '.js-open-wc-list', function() {
        const type = $(this).data('type');
        const ids = getList(type);

        $('#wc-list-modal-title').text(type === 'wishlist' ? 'Мои закладки (Избранное)' : 'Сравнение товаров');
        $('#wc-list-modal-content').html('<div class="uk-text-center uk-padding"><div uk-spinner="ratio: 1.5"></div></div>');

        $.post(ajaxUrl, {
            action: 'uikit_load_wc_list',
            list_type: type,
            ids: ids
        }, function(html) {
            $('#wc-list-modal-content').html(html);
        });
    });

    // Удаление товара прямо внутри модального окна
    $(document).on('click', '.js-remove-list-item', function() {
        const type = $(this).data('type');
        const id = parseInt($(this).data('id'));
        let list = getList(type).filter(item => item !== id);
        saveList(type, list);

        // Перезагружаем содержимое окна
        $('.js-open-wc-list[data-type="' + type + '"]').trigger('click');
    });

    // Инициализация при загрузке страницы
    updateUI();
});
</script>
<!-- Модальное окно Быстрого просмотра (Quick View) -->
<div id="quick-view-modal" class="uk-modal-container" uk-modal>
    <div class="uk-modal-dialog uk-modal-body uk-width-2xlarge">
        <button class="uk-modal-close-default" type="button" uk-close></button>
        <div id="quick-view-content">
            <div class="uk-text-center uk-padding"><div uk-spinner="ratio: 1.5"></div></div>
        </div>
    </div>
</div>

<script>
jQuery(function($) {
    const ajaxUrl = '<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>';

    $(document).on('click', '.js-quick-view', function(e) {
        e.preventDefault();
        const productId = $(this).data('id');

        $('#quick-view-content').html('<div class="uk-text-center uk-padding"><div uk-spinner="ratio: 1.5"></div></div>');
        UIkit.modal('#quick-view-modal').show();

        $.post(ajaxUrl, {
            action: 'uikit_quick_view',
            product_id: productId
        }, function(html) {
            $('#quick-view-content').html(html);
        });
    });
});
</script>

<!-- Модальное окно "Заказать обратный звонок" -->
<div id="callback-modal" uk-modal>
    <div class="uk-modal-dialog uk-modal-body uk-width-medium">
        <button class="uk-modal-close-default" type="button" uk-close></button>
        <h3 class="uk-modal-title uk-h4">Заказать обратный звонок</h3>
        <p class="uk-text-small uk-text-muted">Оставьте ваш номер, и менеджер перезвонит вам в ближайшее время.</p>

        <form id="uikit-callback-form" class="uk-form-stacked">
            <?php wp_nonce_field( 'uikit_callback_nonce', 'cb_nonce' ); ?>
            <!-- Скрытое поле-ловушка от спам-ботов -->
            <input type="text" name="cb_hp" style="display:none !important;" tabindex="-1" autocomplete="off">

            <div class="uk-margin-small">
                <label class="uk-form-label uk-text-bold" for="cb-name">Ваше имя</label>
                <div class="uk-form-controls">
                    <input class="uk-input" id="cb-name" name="cb_name" type="text" placeholder="Алексей">
                </div>
            </div>

            <div class="uk-margin-small">
                <label class="uk-form-label uk-text-bold" for="cb-phone">Телефон <span class="uk-text-danger">*</span></label>
                <div class="uk-form-controls">
                    <input class="uk-input" id="cb-phone" name="cb_phone" type="tel" placeholder="+7 (___) ___-__-__" required>
                </div>
            </div>

            <div class="uk-margin-small">
                <label class="uk-form-label uk-text-bold" for="cb-time">Удобное время для звонка</label>
                <div class="uk-form-controls">
                    <select class="uk-select" id="cb-time" name="cb_time">
                        <option value="В ближайшее время">В ближайшее время</option>
                        <option value="С 09:00 до 12:00">С 09:00 до 12:00</option>
                        <option value="С 12:00 до 15:00">С 12:00 до 15:00</option>
                        <option value="С 15:00 до 18:00">С 15:00 до 18:00</option>
                    </select>
                </div>
            </div>

            <div class="uk-margin-top">
                <button type="submit" id="cb-submit-btn" class="uk-button uk-button-primary uk-width-1-1">
                    Жду звонка
                </button>
            </div>
        </form>
    </div>
</div>

<script>
jQuery(function($) {
    $('#uikit-callback-form').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const $btn = $('#cb-submit-btn');
        const originalText = $btn.text();

        $btn.prop('disabled', true).html('<span uk-spinner="ratio: 0.6" class="uk-margin-small-right"></span> Отправка...');

        $.post('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', $form.serialize() + '&action=uikit_send_callback', function(response) {
            $btn.prop('disabled', false).text(originalText);

            if (response.success) {
                UIkit.modal('#callback-modal').hide();
                $form[0].reset();
                UIkit.notification({
                    message: '<span uk-icon="check" class="uk-margin-small-right"></span> ' + response.data,
                    status: 'success',
                    pos: 'top-right',
                    timeout: 4500
                });
            } else {
                UIkit.notification({
                    message: '<span uk-icon="warning" class="uk-margin-small-right"></span> ' + response.data,
                    status: 'danger',
                    pos: 'top-right',
                    timeout: 4500
                });
            }
        }).fail(function() {
            $btn.prop('disabled', false).text(originalText);
            UIkit.notification({ message: 'Ошибка соединения с сервером.', status: 'danger', pos: 'top-right' });
        });
    });
});
</script>


<?php wp_footer(); ?>
</body>
</html>
