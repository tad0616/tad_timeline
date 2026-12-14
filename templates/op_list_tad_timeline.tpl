<{include file="$xoops_rootpath/modules/tad_timeline/templates/op_tad_timeline_tools.tpl"}>

<div class="mod-section-bar">
  <h3 class="mod-section-title"><{$smarty.const._MD_TAD_TIMELINE_LIST_EVENT}></h3>
  <{if $item_count_label|default:''}>
    <span class="mod-count-badge"><{$item_count_label|escape:'html'}></span>
  <{/if}>
</div>

<{if $all_content|default:false}>
  <table
    class="table mod-table"
    data-toggle="table"
    data-pagination="true"
    data-page-size="20"
    data-page-list="[10, 20, 50, 100, All]"
    data-search="true"
    data-mobile-responsive="true"
    data-sticky-header="true"
  >
    <caption class="visually-hidden"><{$smarty.const._MD_TAD_TIMELINE_LIST_EVENT}></caption>
    <thead>
      <tr>
        <th scope="col" data-field="event_date" data-sortable="true">
          <{$smarty.const._MD_TAD_TIMELINE_EVENT_DATE}>
        </th>
        <th scope="col" data-field="text_headline" data-sortable="true">
          <{$smarty.const._MD_TAD_TIMELINE_TEXT_HEADLINE}>
        </th>
        <{if $edit_event|default:false}>
          <th scope="col" data-field="actions" data-sortable="false">
            <{$smarty.const._TAD_FUNCTION}>
          </th>
        <{/if}>
      </tr>
    </thead>

    <tbody id="tad_timeline_sort">
      <{foreach from=$all_content item=data}>
        <tr id="tr_<{$data.timeline_sn}>">
          <td>
            <span class="mod-date-pill">
              <{$data.year}><{if $data.month|default:false}>-<{$data.month}><{if $data.day|default:false}>-<{$data.day}><{/if}><{/if}>
            </span>
          </td>

          <td>
            <a href="<{$xoops_url}>/modules/tad_timeline/index.php?timeline_sn=<{$data.timeline_sn}>" class="mod-event-link"><{$data.text_headline}></a>
            <{if $data.list_file|default:''}>
              <div class="mod-event-files"><{$data.list_file}></div>
            <{/if}>
          </td>

          <{if $edit_event|default:false}>
            <td class="text-nowrap">
              <{if $data.can_edit|default:false}>
                <div class="mod-row-actions">
                  <a href="<{$action|default:''|escape:'html'}>?op=tad_timeline_form&amp;timeline_sn=<{$data.timeline_sn}>" class="btn btn-sm btn-mod-warning">
                    <i class="fa fa-pencil" aria-hidden="true"></i>
                    <span><{$smarty.const._TAD_EDIT}></span>
                    <span class="visually-hidden">：<{$data.text_headline}></span>
                  </a>
                  <button type="button" class="btn btn-sm btn-mod-danger" onclick="delete_tad_timeline_func(<{$data.timeline_sn}>);">
                    <i class="fa fa-trash" aria-hidden="true"></i>
                    <span><{$smarty.const._TAD_DEL}></span>
                    <span class="visually-hidden">：<{$data.text_headline}></span>
                  </button>
                </div>
              <{/if}>
            </td>
          <{/if}>
        </tr>
      <{/foreach}>
    </tbody>
  </table>
<{else}>
  <div class="mod-empty-state">
    <div class="mod-empty-icon" aria-hidden="true"><i class="fa fa-calendar"></i></div>
    <p class="mod-empty-text"><{$smarty.const._MD_TAD_TIMELINE_EMPTY}></p>
  </div>
<{/if}>
