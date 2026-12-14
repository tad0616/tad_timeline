<div class="mod-page-header">
  <div class="mod-page-title-group">
    <h2 class="mod-page-title">
      <{if $is_admin_page|default:false}>
        <{$smarty.const._MD_TAD_TIMELINE_EDIT}>
      <{else}>
        <{$smarty.const._MD_TAD_TIMELINE_SMNAME1}>
      <{/if}>
    </h2>
    <p class="mod-page-subtitle">
      <{if $is_admin_page|default:false}>
        <{$smarty.const._MA_TAD_TIMELINE_ADMIN_DESC}>
      <{else}>
        <{$smarty.const._MD_TAD_TIMELINE_PAGE_DESC}>
      <{/if}>
    </p>
  </div>

  <div class="mod-header-actions">
    <{if $edit_event|default:false}>
      <button type="button" class="btn btn-mod-primary" id="add_event" aria-controls="edit_timeline" aria-expanded="false">
        <i class="fa fa-square-plus" aria-hidden="true"></i>
        <span><{$smarty.const._MD_TAD_TIMELINE_ADD_EVENT}></span>
      </button>
    <{/if}>

    <{if $now_op|default:''=="list_tad_timeline"}>
      <a href="<{$mode_url|default:''|escape:'html'}>?op=timeline_mode" class="btn btn-mod-outline">
        <i class="fa fa-timeline" aria-hidden="true"></i>
        <span><{$smarty.const._MD_TAD_TIMELINE_TIMELINE_MODE}></span>
      </a>
    <{else}>
      <a href="<{$mode_url|default:''|escape:'html'}>?op=list_tad_timeline" class="btn btn-mod-outline">
        <i class="fa fa-list" aria-hidden="true"></i>
        <span><{$smarty.const._MD_TAD_TIMELINE_LIST_MODE}></span>
      </a>
    <{/if}>

    <{if ($is_admin_page|default:false) && ($pref_url|default:'')}>
      <a href="<{$pref_url|escape:'html'}>" class="btn btn-mod-secondary">
        <i class="fa fa-gear" aria-hidden="true"></i>
        <span><{$smarty.const._MA_TAD_TIMELINE_PREFERENCES}></span>
      </a>
    <{/if}>
  </div>
</div>

<!-- 判斷目前使用者是否有：發布權限 -->
<{if $edit_event|default:false}>
  <!--收合式新增事件表單-->
  <div class="mod-panel" style="display: none;" id="edit_timeline">
    <h3 class="mod-panel-title"><{$smarty.const._MD_TAD_TIMELINE_ADD_EVENT}></h3>
    <{include file="$xoops_rootpath/modules/tad_timeline/templates/op_tad_timeline_form.tpl"}>
  </div>
  <script>
    $(function () {
      $('#add_event').on('click', function () {
        var $form = $('#edit_timeline');
        $form.toggle();
        var shown = $form.is(':visible');
        $(this).attr('aria-expanded', shown ? 'true' : 'false');
        if (shown) {
          $('#year').trigger('focus');
        }
      });

      $('#cancel_add_event').on('click', function () {
        $('#edit_timeline').hide();
        $('#add_event').attr('aria-expanded', 'false').trigger('focus');
      });
    });
  </script>
<{/if}>
