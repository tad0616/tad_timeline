<{include file="$xoops_rootpath/modules/tad_timeline/templates/op_tad_timeline_tools.tpl"}>

<{if ($edit_event|default:false) && ($current_sn|default:false)}>
  <div class="mod-current-event-bar">
    <div class="mod-current-event-info">
      <{$smarty.const._MD_TAD_TIMELINE_CURRENT_EVENT}>：<{$current_headline|default:''|escape:'html'}>
    </div>
    <div class="mod-current-event-actions">
      <a href="<{$action|default:''|escape:'html'}>?op=tad_timeline_form&amp;timeline_sn=<{$current_sn|escape:'html'}>" class="btn btn-sm btn-mod-warning">
        <i class="fa fa-pencil" aria-hidden="true"></i>
        <span><{$smarty.const._TAD_EDIT}></span>
        <span class="visually-hidden">：<{$current_headline|default:''|escape:'html'}></span>
      </a>
      <button type="button" class="btn btn-sm btn-mod-danger" onclick="delete_tad_timeline_func(<{$current_sn|escape:'html'}>);">
        <i class="fa fa-trash" aria-hidden="true"></i>
        <span><{$smarty.const._TAD_DEL}></span>
        <span class="visually-hidden">：<{$current_headline|default:''|escape:'html'}></span>
      </button>
    </div>
  </div>
<{/if}>

<{if $have_content|default:false}>
  <div class="mod-section-bar">
    <h3 class="mod-section-title"><{$smarty.const._MD_TAD_TIMELINE_TIMELINE_MODE}></h3>
    <{if $item_count_label|default:''}>
      <span class="mod-count-badge"><{$item_count_label|escape:'html'}></span>
    <{/if}>
  </div>
  <!-- BEGIN TimelineJS -->
  <div class="mod-timeline-stage">
    <div id="my-timeline" class="mod-timeline-canvas"></div>
  </div>
  <script>
    var additionalOptions = {
      start_at_end: false,
      default_bg_color: {r:255, g:255, b:255},
      start_at_slide: <{$start_at_slide|default:0}>,
      language: '<{$timeline_lang|default:'zh-tw'|escape:'javascript'}>'
    };

    window.timeline = new TL.Timeline('my-timeline', '<{$xoops_url}>/uploads/tad_timeline/tad_timeline.json', additionalOptions);
  </script>
  <!-- END TimelineJS -->
<{else}>
  <div class="mod-empty-state">
    <div class="mod-empty-icon" aria-hidden="true"><i class="fa fa-calendar"></i></div>
    <p class="mod-empty-text"><{$smarty.const._MD_TAD_TIMELINE_EMPTY}></p>
  </div>
<{/if}>
