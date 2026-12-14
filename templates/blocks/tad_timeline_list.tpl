<{if $block.have_content|default:false}>
  <div class="mod-tad-timeline">
    <{if $block.mode!="timeline"}>
      <div class="mod-table-wrap" tabindex="0" role="region" aria-label="<{$smarty.const._MB_TAD_TIMELINE_LIST_CAPTION|escape:'html'}>">
        <table class="table mod-table">
          <caption class="visually-hidden"><{$smarty.const._MB_TAD_TIMELINE_LIST_CAPTION}></caption>
          <thead>
            <tr>
              <th scope="col">
                <{$smarty.const._MB_TAD_TIMELINE_EVENT_DATE}>
              </th>
              <th scope="col">
                <{$smarty.const._MB_TAD_TIMELINE_TEXT_HEADLINE}>
              </th>
            </tr>
          </thead>

          <tbody>
            <{foreach from=$block.all_content item=data}>
              <tr>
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
              </tr>
            <{/foreach}>
          </tbody>
        </table>
      </div>
    <{else}>
      <!-- BEGIN TimelineJS -->
      <div class="mod-timeline-stage">
        <div id="my-timeline-block" class="mod-timeline-canvas"></div>
      </div>
      <script>
        var additionalOptions = {
          start_at_end: false,
          default_bg_color: {r:255, g:255, b:255},
          start_at_slide: <{$block.start_at_slide|default:0}>,
          language: '<{$block.timeline_lang|default:'zh-tw'|escape:'javascript'}>'
        };

        window.timeline = new TL.Timeline('my-timeline-block', '<{$xoops_url}>/uploads/tad_timeline/tad_timeline.json', additionalOptions);
      </script>
      <!-- END TimelineJS -->
    <{/if}>
  </div>
<{/if}>
