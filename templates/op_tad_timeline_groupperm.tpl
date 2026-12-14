<div class="mod-page-header">
  <div class="mod-page-title-group">
    <h2 class="mod-page-title"><{$perm_page_title|default:$smarty.const._MA_TADTIMELI_PERM_TITLE|escape:'html'}></h2>
    <{if $perm_desc|default:''}>
      <p class="mod-page-subtitle"><{$perm_desc|escape:'html'}></p>
    <{/if}>
  </div>
  <{if $pref_url|default:''}>
    <div class="mod-header-actions">
      <a href="<{$pref_url|escape:'html'}>" class="btn btn-mod-secondary">
        <i class="fa fa-gear" aria-hidden="true"></i>
        <span><{$smarty.const._MA_TAD_TIMELINE_PREFERENCES}></span>
      </a>
    </div>
  <{/if}>
</div>

<div class="mod-panel mod-perm-panel">
  <{$permission_content|default:''}>
</div>
