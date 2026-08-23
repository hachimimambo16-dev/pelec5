<div class="ibox">
    <div class="ibox-title">
        {{ $boxtitle }}
    </div>
    <div class="ibox-content">
        {{ $boxcontent }}
    </div>
    @isset($boxfooter)
        <div class="ibox-footer">
            {{ $boxfooter }}
        </div>
    @endisset
</div>