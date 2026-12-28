<template>
  <ol>
    <li v-for="(rule, idx) in list" :key="idx">
      {{ rule.title }}
      <rules-list-component v-if="rule.rules" :list="rule.rules"/>
    </li>
  </ol>
</template>

<script>
export default {
  name: "RulesListComponent",
  props: {
    list: {
      type: Array,
      required: true
    }
  }
}
</script>

<style scoped>

ol {
  /* убираем стандартную нумерацию */
  list-style: none;
  /* Идентифицируем счетчик и даем ему имя li. Значение счетчика не указано - по умолчанию оно равно 0 */
  counter-reset: li;
}

ol > li {
  margin-left: 20px;
}

li{
  margin-bottom: 10px;
}

li > ol {
  margin-top: 5px;
}

li:before {
  /* Определяем элемент, который будет нумероваться — li. Псевдоэлемент before указывает, что содержимое, вставляемое при помощи свойства content, будет располагаться перед пунктами списка. Здесь же устанавливается значение приращения счетчика (по умолчанию равно 1). */
  counter-increment: li;
  /* С помощью свойства content выводится номер пункта списка. counters() означает, что генерируемый текст представляет собой значения всех счетчиков с таким именем. Точка в кавычках добавляет разделяющую точку между цифрами, а точка с пробелом добавляется перед содержимым каждого пункта списка */
  content: counters(li, ".") ". ";
  margin-right: 10px;
}



</style>