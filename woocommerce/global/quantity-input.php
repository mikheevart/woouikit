<?php
defined( 'ABSPATH' ) || exit;

if ( isset( $max_value ) && isset( $min_value ) && $max_value && $min_value === $max_value ) {
    ?>
    <div class="quantity hidden">
        <input type="hidden" id="<?php echo esc_attr( $input_id ); ?>" class="qty" name="<?php echo esc_attr( $input_name ); ?>" value="<?php echo esc_attr( $min_value ); ?>" />
    </div>
    <?php
} else {
    ?>
    <div class="quantity uk-flex uk-flex-middle uk-margin-small-right">
        <button type="button" class="uk-button uk-button-default uk-padding-small qty-btn minus" aria-label="Уменьшить">
            <span uk-icon="minus"></span>
        </button>

        <input
            type="number"
            id="<?php echo esc_attr( $input_id ); ?>"
            class="uk-input uk-form-width-xsmall uk-text-center qty"
            step="<?php echo esc_attr( $step ); ?>"
            min="<?php echo esc_attr( $min_value ); ?>"
            max="<?php echo esc_attr( 0 < $max_value ? $max_value : '' ); ?>"
            name="<?php echo esc_attr( $input_name ); ?>"
            value="<?php echo esc_attr( $input_value ); ?>"
            title="Количество"
            inputmode="numeric" />

        <button type="button" class="uk-button uk-button-default uk-padding-small qty-btn plus" aria-label="Уменьшить">
            <span uk-icon="plus"></span>
        </button>
    </div>
    <?php
}
