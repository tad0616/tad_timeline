<h2 class="visually-hidden"><{$smarty.const._MD_TAD_TIMELINE_EDIT_EVENT}></h2>

<form action="<{$action|default:''|escape:'html'}>" method="post" id="myForm" enctype="multipart/form-data">

  <!--事件年-->
  <div class="row mb-3">
    <label class="col-md-2 col-form-label text-sm-end" for="year">
      <{$smarty.const._MD_TAD_TIMELINE_YEAR}>
    </label>
    <div class="col-md-4">
      <div class="input-group">
          <span class="input-group-text"><{$smarty.const._MD_TAD_TIMELINE_AD}></span>
          <input type="number" name="year" id="year" class="form-control validate[required, custom[integer], minSize[4], maxSize[4]]" value="<{$year|default:''|escape:'html'}>" placeholder="<{$smarty.const._MD_TAD_TIMELINE_YEAR}>">
          <span class="input-group-text"><{$smarty.const._MD_TAD_TIMELINE_Y}></span>
      </div>
    </div>

    <!--事件月-->
    <div class="col-md-2">
      <div class="input-group">
        <input type="number" name="month" id="month" aria-label="<{$smarty.const._MD_TAD_TIMELINE_MONTH}>" class="form-control validate[custom[integer], min[1], max[12]]" value="<{$month|default:''|escape:'html'}>" placeholder="<{$smarty.const._MD_TAD_TIMELINE_MONTH}>">
          <span class="input-group-text"><{$smarty.const._MD_TAD_TIMELINE_M}></span>
      </div>
    </div>

    <!--事件日-->
    <div class="col-md-2">
      <div class="input-group">
        <input type="number" name="day" id="day" aria-label="<{$smarty.const._MD_TAD_TIMELINE_DAY}>" class="form-control validate[custom[integer], min[1], max[31]]" value="<{$day|default:''|escape:'html'}>" placeholder="<{$smarty.const._MD_TAD_TIMELINE_DAY}>">
          <span class="input-group-text"><{$smarty.const._MD_TAD_TIMELINE_D}></span>
      </div>
    </div>
  </div>

  <!--事件標題-->
  <div class="row mb-3">
    <label class="col-md-2 col-form-label text-sm-end" for="text_headline">
      <{$smarty.const._MD_TAD_TIMELINE_TEXT_HEADLINE}>
    </label>
    <div class="col-md-10">
      <input type="text" name="text_headline" id="text_headline" class="form-control validate[required]" value="<{$text_headline|default:''|escape:'html'}>" placeholder="<{$smarty.const._MD_TAD_TIMELINE_TEXT_HEADLINE}>">
    </div>
  </div>

  <!--事件說明-->
  <div class="row mb-3">
    <label class="col-md-2 col-form-label text-sm-end" for="text_text">
      <{$smarty.const._MD_TAD_TIMELINE_TEXT_TEXT}>
    </label>
    <div class="col-md-10">
      <textarea name="text_text" id="text_text" class="form-control" cols="30" rows="4"><{$text_text|default:''|escape:'html'}></textarea>
    </div>
  </div>

  <!--上傳-->
  <div class="row mb-3">
    <label class="col-md-2 col-form-label text-sm-end">
      <{$smarty.const._MD_TAD_TIMELINE_UP_EVENT_SN}>
    </label>
    <div class="col-md-10">
      <{$up_timeline_sn_form|default:''}>
    </div>
  </div>

  <div class="text-center">

    <!--事件編號-->
    <input type='hidden' name="timeline_sn" value="<{$timeline_sn|default:''|escape:'html'}>">

    <{$token_form|default:''}>

    <input type="hidden" name="op" value="<{$next_op|default:''|escape:'html'}>">
    <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i>  <{$smarty.const._TAD_SAVE}></button>
  </div>
</form>