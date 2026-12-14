<{if ($now_op|default:'')=="tad_timeline_form"}>
  <div class="mod-page-header">
    <div class="mod-page-title-group">
      <h2 class="mod-page-title">
        <{if $timeline_sn|default:false}>
          <{$smarty.const._MD_TAD_TIMELINE_EDIT_EVENT}>
        <{else}>
          <{$smarty.const._MD_TAD_TIMELINE_ADD_EVENT}>
        <{/if}>
      </h2>
    </div>
    <div class="mod-header-actions">
      <a href="<{$cancel_url|default:$action|escape:'html'}>" class="btn btn-mod-secondary">
        <i class="fa fa-arrow-left" aria-hidden="true"></i>
        <span><{$smarty.const._MD_TAD_TIMELINE_BACK_LIST}></span>
      </a>
    </div>
  </div>
  <div class="mod-panel">
<{/if}>

<form action="<{$action|default:''|escape:'html'}>" method="post" id="myForm" class="mod-form" enctype="multipart/form-data">

  <!--事件年-->
  <div class="row mb-3 align-items-center">
    <label class="col-md-2 col-form-label text-md-end" for="year">
      <{$smarty.const._MD_TAD_TIMELINE_YEAR}>
    </label>
    <div class="col-md-4 mb-2 mb-md-0">
      <div class="input-group">
        <span class="input-group-text"><{$smarty.const._MD_TAD_TIMELINE_AD}></span>
        <input type="number" name="year" id="year" class="form-control validate[required, custom[integer], minSize[4], maxSize[4]]" value="<{$year|default:''|escape:'html'}>" placeholder="<{$smarty.const._MD_TAD_TIMELINE_YEAR}>">
        <span class="input-group-text"><{$smarty.const._MD_TAD_TIMELINE_Y}></span>
      </div>
    </div>

    <!--事件月-->
    <div class="col-md-3 mb-2 mb-md-0">
      <div class="input-group">
        <input type="number" name="month" id="month" aria-label="<{$smarty.const._MD_TAD_TIMELINE_MONTH}>" class="form-control validate[custom[integer], min[1], max[12]]" value="<{$month|default:''|escape:'html'}>" placeholder="<{$smarty.const._MD_TAD_TIMELINE_MONTH}>">
        <span class="input-group-text"><{$smarty.const._MD_TAD_TIMELINE_M}></span>
      </div>
    </div>

    <!--事件日-->
    <div class="col-md-3">
      <div class="input-group">
        <input type="number" name="day" id="day" aria-label="<{$smarty.const._MD_TAD_TIMELINE_DAY}>" class="form-control validate[custom[integer], min[1], max[31]]" value="<{$day|default:''|escape:'html'}>" placeholder="<{$smarty.const._MD_TAD_TIMELINE_DAY}>">
        <span class="input-group-text"><{$smarty.const._MD_TAD_TIMELINE_D}></span>
      </div>
    </div>
  </div>

  <!--事件標題-->
  <div class="row mb-3 align-items-center">
    <label class="col-md-2 col-form-label text-md-end" for="text_headline">
      <{$smarty.const._MD_TAD_TIMELINE_TEXT_HEADLINE}>
    </label>
    <div class="col-md-10">
      <input type="text" name="text_headline" id="text_headline" class="form-control validate[required]" value="<{$text_headline|default:''|escape:'html'}>" placeholder="<{$smarty.const._MD_TAD_TIMELINE_TEXT_HEADLINE}>">
    </div>
  </div>

  <!--事件說明-->
  <div class="row mb-3">
    <label class="col-md-2 col-form-label text-md-end" for="text_text">
      <{$smarty.const._MD_TAD_TIMELINE_TEXT_TEXT}>
    </label>
    <div class="col-md-10">
      <textarea name="text_text" id="text_text" class="form-control" cols="30" rows="4"><{$text_text|default:''|escape:'html'}></textarea>
    </div>
  </div>

  <!--上傳-->
  <div class="row mb-3">
    <label class="col-md-2 col-form-label text-md-end">
      <{$smarty.const._MD_TAD_TIMELINE_UP_EVENT_SN}>
    </label>
    <div class="col-md-10">
      <{$up_timeline_sn_form|default:''}>
    </div>
  </div>

  <div class="mod-form-actions">
    <!--事件編號-->
    <input type="hidden" name="timeline_sn" value="<{$timeline_sn|default:''|escape:'html'}>">
    <{$token_form|default:''}>
    <input type="hidden" name="op" value="<{$next_op|default:''|escape:'html'}>">

    <button type="submit" class="btn btn-mod-primary">
      <i class="fa fa-floppy-disk" aria-hidden="true"></i>
      <span><{$smarty.const._TAD_SAVE}></span>
    </button>

    <{if ($now_op|default:'')=="tad_timeline_form"}>
      <a href="<{$cancel_url|default:$action|escape:'html'}>" class="btn btn-mod-secondary">
        <{$smarty.const._MD_TAD_TIMELINE_CANCEL}>
      </a>
    <{else}>
      <button type="button" class="btn btn-mod-secondary" id="cancel_add_event">
        <{$smarty.const._MD_TAD_TIMELINE_CANCEL}>
      </button>
    <{/if}>
  </div>
</form>

<{if ($now_op|default:'')=="tad_timeline_form"}>
  </div>
<{/if}>
