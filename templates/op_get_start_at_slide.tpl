<h2 class="visually-hidden"><{$smarty.const._MD_TAD_TIMELINE_LIST_EVENT}></h2>

<{if $have_content|default:false}>
  <!-- BEGIN TimelineJS -->
  <div id="my-timeline" style="width: 100%; height: 600px"></div>
  <script>
    var additionalOptions = {
      start_at_end: false,
      default_bg_color: {r:255, g:255, b:255},
      start_at_slide: <{$start_at_slide|default:0}>,
      language: '<{$timeline_lang|default:'zh-tw'|escape:'javascript'}>'
    }

    window.timeline = new TL.Timeline('my-timeline','<{$xoops_url}>/uploads/tad_timeline/tad_timeline.json',
    additionalOptions);
  </script>
  <!-- END TimelineJS -->
<{else}>
  <div class="bg-light p-5 rounded-3 m-3 text-center">
    <p class="fs-3 mb-0"><{$smarty.const._MD_TAD_TIMELINE_EMPTY}></p>
  </div>
<{/if}>

<{include file="$xoops_rootpath/modules/tad_timeline/templates/op_tad_timeline_tools.tpl"}>
