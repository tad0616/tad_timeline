<h2 class="visually-hidden"><{$smarty.const._MD_TAD_TIMELINE_LIST_EVENT}></h2>
<{if $all_content|default:false}>
  <table class="table table-striped table-bordered table-hover">
    <caption class="visually-hidden"><{$smarty.const._MD_TAD_TIMELINE_LIST_EVENT}></caption>
    <thead>
      <tr class="table-info">
        <th scope="col">
          <{$smarty.const._MD_TAD_TIMELINE_EVENT_DATE}>
        </th>
        <th scope="col">
          <!--事件標題-->
          <{$smarty.const._MD_TAD_TIMELINE_TEXT_HEADLINE}>
        </th>
        <{if $edit_event|default:false}>
          <th scope="col"><{$smarty.const._TAD_FUNCTION}></th>
        <{/if}>
      </tr>
    </thead>

    <tbody id="tad_timeline_sort">
      <{foreach from=$all_content item=data}>
        <tr id="tr_<{$data.timeline_sn}>">

          <td>
            <{$data.year}><{if $data.month|default:false}>-<{$data.month}><{if $data.day|default:false}>-<{$data.day}><{/if}><{/if}>
          </td>

          <td>
            <!--事件標題-->
            <a href="<{$xoops_url}>/modules/tad_timeline/index.php?timeline_sn=<{$data.timeline_sn}>"><{$data.text_headline}></a>
            <{$data.list_file}>
          </td>

          <{if $edit_event|default:false}>
            <td class="text-nowrap">
              <{if $data.can_edit|default:false}>
                <button type="button" class="btn btn-sm btn-danger" onclick="delete_tad_timeline_func(<{$data.timeline_sn}>);"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}><span class="visually-hidden">：<{$data.text_headline}></span></button>
                <a href="<{$xoops_url}>/modules/tad_timeline/index.php?op=tad_timeline_form&amp;timeline_sn=<{$data.timeline_sn}>" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}><span class="visually-hidden">：<{$data.text_headline}></span></a>
              <{/if}>
            </td>
          <{/if}>
        </tr>
      <{/foreach}>
    </tbody>
  </table>
  <{$bar|default:''}>
<{else}>
  <div class="bg-light p-5 rounded-3 m-3 text-center">
    <p class="fs-3 mb-0"><{$smarty.const._MD_TAD_TIMELINE_EMPTY}></p>
  </div>
<{/if}>

<{include file="$xoops_rootpath/modules/tad_timeline/templates/op_tad_timeline_tools.tpl"}>
