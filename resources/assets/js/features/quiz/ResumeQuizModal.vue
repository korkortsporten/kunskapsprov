<template>
  <div class="modal fade" id="resumequiz" tabindex="-1" role="dialog" aria-labelledby="resumequiz" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLongTitle">{{ modal.title ? modal.title : 'Återuppta test' }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div v-if="!modal.message" class="modal-body">
          Det finns redan ett påbörjatt teoritest. Vill du öppna det teoritest eller starta ett nytt? <br>
          <b>Obs</b> startar du ett nytt teoritest kommer det pågående testet tas bort.
        </div>
        <div v-else v-html="modal.message" class="modal-body"></div>
        <div class="modal-footer">
          <div class="d-none d-sm-block">
            <button class="btn btn-default" data-dismiss="modal">{{ modal.close ? modal.close : 'Stäng' }}</button>
            <a :href="'/teoritester/'+resume.slug" class="btn btn-alt">{{ modal.new ? modal.new : 'Nytt test' }}</a>
            <a :href="'/teoritester/'+resume.slug+'/'+resume.resultId" class="btn btn-primary">{{ modal.title ? modal.title : 'Återuppta test' }}</a>
          </div>
          <div class="d-block d-sm-none mr-auto">
            <div>
              <a :href="'/teoritester/'+resume.slug+'/'+resume.resultId" class="btn btn-primary">Återuppta test</a>
              <hr>
            </div>
            <div>
              <a :href="'/teoritester/'+resume.slug" class="btn btn-alt">Nytt test</a>
              <hr>
            </div>
            <div>
              <button class="btn btn-default" data-dismiss="modal">Stäng</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
  export default {
    props: ['modal', 'resume']
  }
</script>
