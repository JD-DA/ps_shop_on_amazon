{**
 * Admin Product Tab - ASIN Field
 *}
<div class="panel">
    <div class="panel-heading">
        <i class="icon-amazon"></i> Amazon Product Settings
    </div>
    <div class="form-wrapper">
        <div class="form-group">
            <label class="control-label col-lg-3">
                Amazon ASIN
            </label>
            <div class="col-lg-9">
                <input type="text"
                       name="amazon_asin"
                       id="amazon_asin"
                       value="{$asin|escape:'html':'UTF-8'}"
                       class="form-control"
                       maxlength="10"
                       placeholder="B08N5WRWNW">
                <p class="help-block">
                    Enter the Amazon ASIN (Amazon Standard Identification Number) for this product.
                    Example: B08N5WRWNW. You can find it in the Amazon product URL or product details section.
                </p>
            </div>
        </div>
    </div>
</div>
