{**
 * Amazon Button Template
 *}
<div class="amazon-button-wrapper">
    <a href="{$amazon_url|escape:'html':'UTF-8'}"
       class="btn btn-amazon"
       target="_blank"
       rel="noopener noreferrer nofollow">
        <span class="amazon-text">{$amazon_text|escape:'html':'UTF-8'}</span>
        <img src="{$module_dir}views/img/logo_amz.png" alt="Amazon" class="amazon-logo">
    </a>
</div>
