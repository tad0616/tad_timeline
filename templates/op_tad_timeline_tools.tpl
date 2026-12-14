<div class="text-end my-4">
  <{if $edit_event|default:false}>
    <{if $current_sn|default:false}>
      <button type="button" class="btn btn-danger" onclick="delete_tad_timeline_func(<{$current_sn|escape:'html'}>);"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}><span class="visually-hidden">：<{$current_headline|default:''|escape:'html'}></span></button>
      <a href="<{$action|default:''|escape:'html'}>?op=tad_timeline_form&amp;timeline_sn=<{$current_sn|escape:'html'}>" class="btn btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}><span class="visually-hidden">：<{$current_headline|default:''|escape:'html'}></span></a>
    <{/if}>
    <button type="button" class="btn btn-primary" id="add_event" aria-controls="edit_timeline" aria-expanded="false"><i class="fa fa-square-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}></button>
  <{/if}>

  <{if $now_op|default:''=="list_tad_timeline"}>
    <a href="<{$mode_url|default:''|escape:'html'}>?op=timeline_mode" class="btn btn-success"><{$smarty.const._MD_TAD_TIMELINE_TIMELINE_MODE}></a>
  <{else}>
    <a href="<{$mode_url|default:''|escape:'html'}>?op=list_tad_timeline" class="btn btn-success"><{$smarty.const._MD_TAD_TIMELINE_LIST_MODE}></a>
  <{/if}>
</div>

<!-- 判斷目前使用者是否有：發布權限 -->
<{if $edit_event|default:false}>
  <!--顯示表單-->
  <div class="card card-body bg-light m-1" style="display: none;" id="edit_timeline">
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
    });
  </script>
<{/if}>
