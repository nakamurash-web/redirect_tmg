# Squad Beyond アンケート回答後にHTMLをその場で展開する

アンケートWidget（Beyond）で最後の設問に回答したら、**下に準備しておいたHTMLをその場でスライド展開**する仕組みです。

これまでの「回答 → ボタンが出現 → クリックでページ切替」をやめ、
**回答した瞬間に、準備しておいた要素が下にニュッと展開される**（ページ遷移なし）形にします。

---

## 仕組みの全体像

1. 最後の設問Widget に `final-question` クラスを付ける
2. 展開したいHTMLを `final-answer-area` クラスのブロックで囲む（初期状態は閉じておく）
3. 選択肢（`.choices_box`）がクリックされたら `is-open` を付けて展開アニメーション

Squad Beyond の DOM 構造では、選択肢のコンテナが `.choices_box` になっています。
最後の設問Widget内の `.choices_box` のクリックを検知します。

---

## 1. Widgetにクラスを付ける

**最後の設問Widget** の「クラス名」設定に以下を追加します。

```
final-question
```

（複数設問がある場合、この機能を発火させたい＝一番最後に答える設問に付けます）

---

## 2. 展開したいHTML

Squad Beyond の「フリーHTML（自由記述）Widget」などに、以下のように **準備しておいたHTMLを `final-answer-area` で囲んで** 配置します。
場所は、アンケートWidgetの **すぐ下** に置いてください。

```html
<div class="final-answer-area">
  <!-- ↓ ここに、これまでボタン先のページに置いていた内容をそのまま入れる -->
  <div class="offer">
    <p class="offer-lead">ご回答ありがとうございます！<br>あなたにおすすめの求人はこちら</p>
    <a href="遷移先URL" class="offer-btn">今すぐ確認する</a>
  </div>
  <!-- ↑ ここまで -->
</div>
```

> ポイント：以前は「ボタンを押すと別ページに飛ぶ」形でしたが、
> その **飛び先ページに載せていた内容を、この `final-answer-area` の中にそのまま持ってくる** だけです。
> どうしても最後に外部リンクへ飛ばしたい場合は、上記のように中に `<a>` リンクを置けばOKです（任意）。

---

## 3. CSS（展開アニメーション）

Squad Beyond の「カスタムCSS」欄に貼り付けます。

```css
/* 準備したHTMLエリア：初期は閉じておく */
.final-answer-area {
  overflow: hidden;
  max-height: 0;
  opacity: 0;
  transform: translateY(-8px);
  transition: max-height 0.6s ease, opacity 0.5s ease, transform 0.5s ease;
}

/* 回答後：展開する */
.final-answer-area.is-open {
  max-height: 2000px; /* 中身より十分大きい値。長い場合は増やす */
  opacity: 1;
  transform: translateY(0);
}
```

---

## 4. JavaScript（回答検知して展開）

Squad Beyond の「カスタムJavaScript（body終了直前など）」欄に貼り付けます。

```javascript
(function () {
  function init() {
    var answerArea    = document.querySelector('.final-answer-area');
    var finalQuestion = document.querySelector('.final-question');
    if (!answerArea || !finalQuestion) return;

    // 設問内の選択肢コンテナ
    var choicesBox = finalQuestion.querySelector('.choices_box') || finalQuestion;

    var opened = false;
    function openArea() {
      if (opened) return;          // 一度だけ展開
      opened = true;
      answerArea.classList.add('is-open');

      // 展開後、その位置へふわっとスクロール（不要なら削除OK）
      setTimeout(function () {
        answerArea.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }, 250);
    }

    // 選択肢クリックで発火
    choicesBox.addEventListener('click', openArea);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
```

---

## 動作

- 最後の設問の選択肢をタップ/クリックした瞬間、`final-answer-area` が下にスライド展開されます
- ボタン出現やページ切替は発生しません（1ページ内で完結）
- 一度展開したら閉じません（`opened` フラグで多重発火を防止）

## カスタマイズ

- **すぐ展開せず一瞬待ちたい**：`openArea` 内を `setTimeout(function(){ answerArea.classList.add('is-open'); }, 400);` に変更
- **スクロール不要**：JS内の `scrollIntoView` の `setTimeout` ブロックを削除
- **中身が長くて途中で切れる**：CSSの `max-height: 2000px;` を大きくする
