<?php
// データベース接続
require 'db.php';

// すべての質問を取得（新しい順）
$stmt = $pdo->query("SELECT * FROM questions ORDER BY created_at DESC");
$questions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>

<head>
  <title>質問一覧</title>
  <meta charset="UTF-8">
  <style>
    .hint-box {
      margin: 20px 0;
      padding: 10px;
      background-color: #f0f8ff;
      border-left: 5px solid #4682b4;
      display: none;
    }

    .hint-buttons button {
      margin-right: 10px;
    }
  </style>
</head>

<body>
  <h1>質問一覧</h1>
  <a href="ask.php">+ 新しい質問を投稿</a>

  <ul>
    <?php foreach ($questions as $q): ?>
      <?php
      // 各質問に対する回答数をカウント
      $stmt = $pdo->prepare("SELECT COUNT(*) FROM answers WHERE question_id = ?");
      $stmt->execute([$q['id']]);
      $answerCount = $stmt->fetchColumn();
      ?>
      <li>
        <a href="question.php?id=<?= $q['id'] ?>">
          <?= htmlspecialchars(mb_substr($q['content'], 0, 30)) ?>...
        </a>
        （<?= $q['created_at'] ?>）
        <a href="delete_question.php?id=<?= $q['id'] ?>" onclick="return confirm('本当にこの質問を削除しますか？');">[質問削除]</a>
        <strong>[回答数: <?= $answerCount ?>]</strong>

        <label style="margin-left: 15px; cursor: pointer;">
          <input type="checkbox" id="solved_<?= $q['id'] ?>" onchange="saveSolvedStatus(this)">
          ←解決済みならチェックお願い！
        </label>
      </li>
    <?php endforeach; ?>
  </ul>



  <div>
    <h3>ミッションで使う構文とか</h3>
    <button onclick="toggleCategory('cond')">条件分岐</button>
    <button onclick="toggleCategory('loop')">繰り返し処理</button>
    <button onclick="toggleCategory('file')">ファイル操作(まだ未完成)</button>
    <div id="cond" class="category-buttons" style="display:none; margin-top:10px;">
      <button onclick="showHint('if')">if 文</button>
      <button onclick="showHint('switch')">switch 文</button>

    </div>

    <div id="loop" class="category-buttons" style="display:none; margin-top:10px;">
      <button onclick="showHint('for')">for 文</button>
      <button onclick="showHint('foreach')">foreach 文</button>
      <button onclick="showHint('while')">while 文</button>
      <button onclick="showHint('do-while')">do-while 文</button>
    </div>
    <div id="file" class="category-buttons" style="display:none; margin-top:10px;">
      <button onclick="showHint('fopen')">fopen</button>
      <button onclick="showHint('fwrite')">fwrite</button>
      <button onclick="showHint('fclose')">fclose</button><br>
      <button onclick="showHint('file')">file</button>
      <button onclick="showHint('fget')">fget</button>
      <button onclick="showHint('fputs')">fputs</button>
      <button onclick="showHint('file_get_contents')">file_get_contents</button>
      <button onclick="showHint('file_put_contents')">file_put_contents</button><br>
      <button onclick="showHint('fgetcsv')">fgetcsv</button>
      <button onclick="showHint('fputcsv')">fputcsv</button>

    </div>


  </div>

  <div id="hint-box" class="hint-box" style="display:none; margin-top:15px; padding:10px; background:#f0f8ff; border-left:5px solid #4682b4;"></div>

  <h2>🏋️‍現在作業中のメンバー</h2>
  <ul id="workers">
    <li><label><input type="checkbox" id="worker_白取" onchange="saveStatus(this)"> 白取</label></li>
    <li><label><input type="checkbox" id="worker_小川" onchange="saveStatus(this)"> 小川</label></li>
    <li><label><input type="checkbox" id="worker_小海" onchange="saveStatus(this)"> 小海</label></li>
    <li><label><input type="checkbox" id="worker_池内" onchange="saveStatus(this)"> 池内</label></li>
    <li><label><input type="checkbox" id="worker_三浦" onchange="saveStatus(this)"> 三浦</label></li>
    <li><label><input type="checkbox" id="worker_北村" onchange="saveStatus(this)"> 北村</label></li>
  </ul>

  <script>
    // カテゴリの表示・非表示を切り替える関数
    function toggleCategory(id) {
      const elem = document.getElementById(id);
      if (elem.style.display === 'block') {
        elem.style.display = 'none';
      } else {
        elem.style.display = 'block';
      }
    }

    // ヒント表示用の関数
    function showHint(type) {
      const hintBox = document.getElementById('hint-box');

      if (hintBox.style.display === 'block' && hintBox.dataset.current === type) {
        hintBox.style.display = 'none';
        hintBox.innerHTML = '';
        hintBox.dataset.current = '';
        return;
      }

      let content = '';
      if (type === 'if') {
        // if文の説明
        if (type === 'if') {
          content = `
                <strong>if 文（条件分岐）</strong><br>
                条件が <code>true</code> のときだけ中の処理を実行します。<br>
                条件が <code>false</code> なら処理はスキップされます。<br><br>
                
                <strong>論理値のイメージ：</strong><br>
                - <code>true</code> は「はい」や「正しい」<br>
                - <code>false</code> は「いいえ」や「正しくない」<br><br>
                
                <code>
                if (条件) {<br>
                  &nbsp;&nbsp;<span style="color: #999;">// 条件が true のときだけ実行される処理</span><br>
                }
                </code><br><br>
                
                <em>例 テストの合否：</em><br>
                
                <code>
                $score = 60;<br>
                if ($score >= 90) {<br>
                  &nbsp;&nbsp;echo "優秀です！";<br>
                } elseif ($score >= 80) {<br>
                  &nbsp;&nbsp;echo "良い成績です！";<br>
                } elseif ($score >= 70) {<br>
                  &nbsp;&nbsp;echo "まあまあです。";<br>
                } elseif ($score >= 60) {<br>
                  &nbsp;&nbsp;echo "合格です！";<br>
                } else {<br>
                  &nbsp;&nbsp;echo "不合格です。";<br>
                }<br><br>
                
                $score = 50;<br>
                if ($score >= 60) {<br>
                  &nbsp;&nbsp;echo "合格です！";<br>
                } else {<br>
                  &nbsp;&nbsp;echo "不合格です。";<br>
                }<br>
                </code><br>
                
                <strong>出力例：</strong><br>
                <code>
                合格です！ (score=60のとき)<br>
                不合格です。 (score=50のとき)<br>
                </code><br>
                <hr>
                
                
                <strong>論理値を使った例：</strong><br>
                <code>
                $id = (なにか入れてる);<br>
                <span style="color: #999;">//$idになにか入っているか確認する</span><br>
                if ($id) {<br>
                  &nbsp;&nbsp;echo "ログイン済みです";<br>
                }<br>
                <strong>出力例：</strong><br> ログイン済みです
                </code><br><br>
                
                
                <strong>具体例 : </strong><br>
                <code>
                $id = "2025";<br>
                <span style="color: #999;">//$idになにか入っているか確認する</span><br>
                if ($id) {<br>
                  echo "ログイン済みです";<br>
                } else {<br>
                  echo "ログインできません";<br>
                }<br>
                <br>
                <strong>出力例：</strong><br> ログイン済みです<br>
                ※ここの$idにはFALSEや0を入れると結果が変わるよ。試してみてね！<br>
                <hr>
                
                <strong>複数条件のネスト（入れ子）例（※mission5-4で使ったよ～）：</strong><br>
                <code>
                if ($row) {<br>
                  <span style="color: #999;">//===は==より厳密！ (比較するものの型とかも判定する)</span><br>
                  &nbsp;&nbsp;if ($row['password'] === $delete_password) {<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;// 投稿を削除する処理<br>
                  &nbsp;&nbsp;} else {<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;echo "パスワードが違います";<br>
                  &nbsp;&nbsp;}<br>
                } else {<br>
                  &nbsp;&nbsp;echo "削除対象が見つかりません";<br>
                }
                </code><br>
                このように、条件の中にさらに条件を書くことで、より細かい判断ができます。
              `;
        }

        // switchの説明
      } else if (type === 'switch') {
        content = `
                <strong>switch 文（条件分岐の一種）</strong><br>
                複数の条件を簡潔に書くための方法です。<br><br>
                <code>
                switch (変数) {<br>
                  &nbsp;&nbsp;case 値1:<br>
                  &nbsp;&nbsp;&nbsp;&nbsp;// 値1のときの処理<br>
                  &nbsp;&nbsp;&nbsp;&nbsp;break;<br>
                  &nbsp;&nbsp;case 値2:<br>
                  &nbsp;&nbsp;&nbsp;&nbsp;// 値2のときの処理<br>
                  &nbsp;&nbsp;&nbsp;&nbsp;break;<br>
                  &nbsp;&nbsp;default:<br>
                  &nbsp;&nbsp;&nbsp;&nbsp;// どの値にも当てはまらないときの処理<br>
                }
                </code><br><br>
                <em>例：曜日によるメッセージ表示</em><br>
                <code>
                $day = "月曜日";<br>
                switch ($day) {<br>
                  &nbsp;&nbsp;case "月曜日":<br>
                  <span style="color: #999;">// --$dayが月曜日なので以下の処理</span><br>
                  &nbsp;&nbsp;&nbsp;&nbsp;echo "今週も頑張ろう！";<br>
                  &nbsp;&nbsp;&nbsp;&nbsp;break;<br>
                  &nbsp;&nbsp;case "金曜日":<br>
                  &nbsp;&nbsp;&nbsp;&nbsp;echo "もうすぐ週末！";<br>
                  &nbsp;&nbsp;&nbsp;&nbsp;break;<br>
                  &nbsp;&nbsp;default:<br>
                  &nbsp;&nbsp;&nbsp;&nbsp;echo "普通の日です。";<br>
                }
                </code><br>
                <strong>出力例：</strong><br>
                <code>
                今週も頑張ろう！<br>
                </code><br>
                <hr>
                <strong>switch 文の使い方のポイント：</strong><br>
                <ul>
                  <li>case の後には値を指定し、break で処理を終了します。</li>
                  <li>default はどの case にも当てはまらない場合の処理です。</li>
                  <li>switch 文は複数の条件を簡潔に書くのに便利です。</li>
                </ul>

                `;
        // foreach文の説明    
      } else if (type === 'foreach') {
        content = `
              <strong>foreach 文（配列の繰り返し）</strong><br>
              配列の中身を1つずつ取り出して処理します。<br><br>
              
              <code>
              foreach ($配列 as $変数) {<br>
                &nbsp;&nbsp;<span style="color: #999;">// 実行する処理</span><br>
              }
              </code><br><br>
              
              <em>例1：配列の中身を1つずつ表示</em><br>
              <code>
              <span style="color: #999;">//--配列$colorsに赤、青、緑を代入</span><br>
              $colors = ["赤", "青", "緑"];<br>
              <span style="color: #999;">//--foreachの中で$colorに配列の要素が順番に一つずつ入る（最初は赤、処理が終わると次の要素に移る）</span><br>
              foreach ($colors as $color) {<br>
                &nbsp;&nbsp;echo "色：$color&lt;br&gt;";<br>
              }
              </code><br>
              
              <strong>出力例：</strong><br>
              <code>
              色：赤<br>
              色：青<br>
              色：緑<br>
              </code><hr><br><br>
              
              
              <em>例2：連想配列（各箱の名前つき配列）のキーと値（※今回は色がキーで果物の名が値）を使う</em><br>
              <code>
              $fruits = [<br>
                &nbsp;&nbsp;"赤" => "りんご",<br>
                &nbsp;&nbsp;"黄" => "バナナ",<br>
                &nbsp;&nbsp;"緑" => "メロン"<br>
              ];<br>
              <span style="color: #999;">//--連想配列$fruitsの中身の名前（$fruit）をキー（$color）と一緒に代入</span><br>
              foreach ($fruits as $color => $fruit) {<br>
              <span style="color: #999;">//--最初は$colorに赤、$fruitにリンゴが入ってる</span><br>
                &nbsp;&nbsp;echo "$color の果物は $fruit です&lt;br&gt;";<br>
              }
              </code><br>
              
              <strong>出力例：</strong><br>
              <code>
              赤 の果物は りんご です<br>
              黄 の果物は バナナ です<br>
              緑 の果物は メロン です<br>
              </code>

              `;
        // while
      } else if (type === 'while') {
        content = `
            <strong>while 文（繰り返し回数が決まってないときとか）</strong><br>
            条件が true の間、繰り返し続けます。<br><br>
            
            <code>
            while (条件) {<br>
            &nbsp;&nbsp;// 実行する処理<br>
            }
            </code><br><br>
            
            <em>例：</em><br>
            <code>
            <span style="color: #999;">//--まずは初期値設定！</span><br>
            $i = 0;<br>
            <span style="color: #999;">//--$iが3未満続ける</span><br>
            while ($i &lt; 3) {<br>
            &nbsp;&nbsp;echo $i . "&lt;br&gt;";<br>
            <span style="color: #999;">//--初期値に+1</span><br>
            &nbsp;&nbsp;$i++;<br>
            <span style="color: #999;">//--↑の条件に戻る</span><br>
            }
            </code><br><br>
            
            <strong>出力例：</strong><br>
            <code>
            0<br>
            1<br>
            2
            </code><br><br>
            
            <hr>
            
            <strong>for 文でも書き換えれるよ～</strong><br>
  
            
            <code>
            for (初期化; 条件; 更新) {<br>
            &nbsp;&nbsp;// 実行する処理<br>
            }
            </code><br><br>
            
            <em>例：</em><br>
            <code>
            for ($i = 0; $i &lt; 3; $i++) {<br>
            &nbsp;&nbsp;echo $i . "&lt;br&gt;";<br>
            }
            </code><br><br>
            
            <strong>出力例：</strong><br>
            <code>
            0<br>
            1<br>
            2
            </code>


          `;
        // for
      } else if (type === 'for') {
        content = `
                <strong>for 文（回数が決まっている繰り返し）</strong><br>
                初期値、条件、初期値の変動（更新）を使って繰り返します。<br><br>
                
                <code>
                for (初期値; 条件; 更新) {<br>
                  &nbsp;&nbsp;// 繰り返す処理<br>
                }
                </code><br><br>
                
                <em>例 ケーキを5個作る：</em><br>
                <code>
                <span style="color: #999;">//--初期値$i=1で1ずつ増やして5以下まで続ける</span><br>
                for ($i = 1; $i <= 5; $i++) {<br>
                  &nbsp;&nbsp;echo "ケーキを{$i}個目 作りました！&lt;br&gt;;<br>
                }
                </code><br><br>
                
                <strong>出力例：</strong><br>
                <code>
                ケーキを1個目 作りました！<br>
                ケーキを2個目 作りました！<br>
                ケーキを3個目 作りました！<br>
                ケーキを4個目 作りました！<br>
                ケーキを5個目 作りました！<br>
                </code><br>
                <a href="https://code-ch.com/php-for/" target="_blank">詳しい解説はこちら(掛け算の九九を見ると多重ループ(ネスト構造)が理解しやすいよ)</a>
          `;
        // do-while
      } else if (type === 'do-while') {
        content = `
            <strong>do-while 文（最低1回は実行する繰り返し、最初に処理を挟みたいときとか）</strong><br>
            条件に関わらず最初の1回は必ず実行し、その後条件をチェックします。<br><br>
            <code>
            do {<br>
              &nbsp;&nbsp;// 実行する処理<br>
            } while (条件);<br>
            </code><br><br>
            <em>例 チョコが二つあってなくなるまで食べる：</em><br>
            <code>
            $chocolate = 2;<br>
            <span style="color: #999;">//--最初に処理</span><br>
            do {<br>
            <span style="color: #999;">//--初期値（$chocolate = 2）から1減らす</span><br>
              &nbsp;&nbsp;$chocolate--;<br>
              &nbsp;&nbsp;echo "チョコを食べた 残り".$chocolate."個！&lt;br&gt";<br>
            <span style="color: #999;">//--処理後に繰り返すか判定</span><br>
            } while ($chocolate > 0);<br>
            </code><br><br>
            
            <strong>出力例：</strong><br>
            <code>
            チョコを食べた 残り1個!<br>
            チョコを食べた 残り0個!<br>
            </code>
          `;
        // ファイル関数：fopen
      } else if (type === 'fopen') {
        content = `
            <strong>fopen（ファイルを開く）</strong><br>
            ファイルを開いて読み書きする準備をします。モード（"r", "w", "a"など）で動作が変わります。<br><br>
            <code>
            <span style="color: #999;">//--ここで"sample.txt"が存在しなかったり、打ち間違えるとエラー<br></span>
            $file = fopen("sample.txt", "w");<br>
            </code>
            <strong>モード例：</strong><br>
            - "r"：読み込み専用（ファイルがなければエラー）<br>
            - "w"：書き込み専用（内容を全削除）<br>
            - "a"：書き込み専用（末尾に追記）<br>
          `;
        // fwrite
      } else if (type === 'fwrite') {
        content = `
            <strong>fwrite（ファイルに書き込む）</strong><br>
            <code>
            fwrite($file, "Hello World!");
            </code><br>
            <em>※fopenで開いたファイルに文字を書き込みます。</em>
          `;
        // fclose  
      } else if (type === 'fclose') {
        content = `
            <strong>fclose（ファイルを閉じる）</strong><br>
            ファイルを使い終わったら閉じる必要があります。<br><br>
            <code>
            fclose($file);
            </code><br><br>
            <hr>
            <code>
            <strong>fopen~fcloseの流れ("w"上書きモード)</strong><br>
            
            $file = fopen("sample.txt", "w");<br>
            fwrite($file, "Hello World!");<br>
            fclose($file);<br><br>
            
            $file = fopen("sample.txt", "w");<br>
            fwrite($file, "こんにちは!");<br>
            fclose($file);
            </code><br><br>
            
            <strong>出力:</strong>
            "sample.txt"というテキストファイルに"こんにちは!"のみ記入される<br><br><hr>
            
            <code>
            <strong>fopen~fcloseの流れ("a"追記モード)</strong><br>
            $file = fopen("sample.txt", "a");<br>
            fwrite($file, "Hello World!".PHP_EOL);<br>
            fclose($file);<br><br>
            
            $file = fopen("sample.txt", "a");<br>
            fwrite($file, "こんにちは!");<br>
            fclose($file);
            </code><br><br>
            
            <strong>出力:</strong>
            "sample.txt"というテキストファイルに"Hello World"、改行して"こんにちは!"と記入される<br><br>
            
        
          `;
        // fget
      } else if (type === 'fget') {
        content = `
            <strong>fget（ファイルから1行ずつ読み込む）</strong><br>
            ファイルの<strong>文字列</strong>を1行ずつ読み込むための関数です。<br><br>
            
            <code>
            <span style="color: #999;">//--ファイル読み込みモードで開く</span><br>
            \$file = fopen("sample.txt", "r");<br>
            <span style="color: #999;">//--1行ずつ読み込む</span><br>
            while (\$line = fgets(\$file)) {<br>
              echo \$line . "&lt;br&gt;";<br>
            }<br>
            fclose(\$file);
            </code><br><br>
            
            <em>例：sample.txt に以下の内容が記述されているとすると</em><br>
            <code>
            AAAA<br>
            BBBB<br>
            CCCC
            </code><br><br>
            
            <strong>出力例：</strong><br>
            <code>
            AAAA<br>
            BBBB<br>
            CCCC
            </code><br><br>

          `;
        // fputs
      } else if (type === 'fputs') {
        content = `
            <strong>fput（ファイルに1行ずつ書き込む→fwriteと同じ）</strong><br>
            ファイルに1行ずつ書き込むための関数です。<br><br>
            
            <code>
            <span style="color: #999;">//--ファイル書き込みモードで開く</span><br>
            \$file = fopen("sample.txt", "w");<br>
            <span style="color: #999;">//--1行ずつ書き込む</span><br>
            fwrite(\$file, "Hello World!\\n");<br>
            fclose(\$file);
            </code><br><br>
            
            <strong>出力例：</strong><br>
            "sample.txt"というテキストファイルに"Hello World!"と記入される<br><br>

          `;
        // file
      } else if (type === 'file') {
        content = `
            <strong>file()（ファイルを配列として読み込む）</strong><br>
            指定したファイルの内容を1行ずつ配列に読み込みます。<br><br>
            
            <em>例：sample.txt に以下の内容が記述されているとすると</em><br>
            <code>
            AAAA<br>
            BBBB<br>
            CCCC
            </code><br><br>
            
            <em>例：</em><br>
            <code>
            <span style="color: #999;">//--sample.txtの内容を1行ずつ配列に読み込む</span><br>
            \$lines = file("sample.txt");<br>
            <span style="color: #999;">//--配列の各行を表示（最初はAAAA）</span><br>
            foreach (\$lines as \$line) {<br>
              echo \$line . "&lt;br&gt;";<br>
            }
            </code><br><br>
            
            <strong>出力例：</strong><br>
            <code>
            AAAA<br>
            BBBB<br>
            CCCC
            </code><br><br>
          `;
      } else if (type === 'fgetcsv') {
        content = `
            <strong>fgetcsv（CSVファイルを読み込む）</strong><br>
            CSV形式のファイルを1行ずつ読み込み、<strong>配列</strong>として返します。<br><br>
            
            <em>例：sample.csv に以下の内容が記述されているとすると</em><br>
            <code>
            名前,年齢,性別<br>
            山田,30,男<br>
            佐藤,25,女
            </code><br><br>
            
            <em>例：</em><br>
            <code>
            \$file = fopen("sample.csv", "r");<br>
            while (\$row = fgetcsv(\$file)) {<br>
              echo implode(", ", \$row) . "&lt;br&gt;";<br>
            }<br>
            fclose(\$file);
            </code><br><br>
            
            <strong>出力例：</strong><br>
            <code>
            名前, 年齢, 性別<br>
            山田, 30, 男<br>
            佐藤, 25, 女
            </code><br><br>

          `;
      } else if (type === 'fputcsv') {
        content = `
            <strong>fputcsv（CSVファイルに書き込む）</strong><br>
            配列のデータをCSV形式でファイルに書き込みます。<br><br>
            
            <em>例：</em><br>
            <code>
            \$file = fopen("sample.csv", "w");<br>
            \$data = ["名前", "年齢", "性別"];<br>
            fputcsv(\$file, \$data);<br>
            \$data = ["山田", 30, "男"];<br>
            fputcsv(\$file, \$data);<br>
            fclose(\$file);
            </code><br><br>
            
            <strong>出力例：</strong><br>
            "sample.csv"というCSVファイルに以下の内容が記入される<br>
            <code>
            名前,年齢,性別<br>
            山田,30,男
            </code><br><br>

          `;
        // file_get_contents  
      } else if (type === 'file_get_contents') {
        content = `
            <strong>file_get_contents（ファイルの内容を読み込む）</strong><br>
            指定したファイルの中身をすべて文字列として読み込みます。<br><br>

            <em>例：sample.txt に以下の内容が記述されているとする</em><br>
            <code>
            AAAA<br>
            BBBB<br>
            CCCC
            </code><br><br>

            <em>例：</em><br>
            <code>
            \$str = file_get_contents("sample.txt");<br>
            echo \$str;
            </code><br><br>

            <strong>出力例（HTMLでは改行されない）：</strong><br>
            <code>
            AAAABBBBCCCC
            </code><br><br>

            <hr>

            <strong>改行をHTMLで表示するには nl2br() を使う</strong><br>
            PHPで改行コード（\\n）を &lt;br&gt; に変換して、ブラウザで改行表示できるようにします。<br><br>

            <em>例：</em><br>
            <code>
            \$str = file_get_contents("sample.txt");<br>
            echo nl2br(\$str);
            </code><br><br>

            <strong>出力例（HTMLで改行される）：</strong><br>
            <code>
            AAAA<br>
            BBBB<br>
            CCCC
            </code>
            `;


      } else if (type === 'file_put_contents') {
        content = `
            <strong>file_put_contents（ファイルに内容を書き込む）</strong><br>
            指定したファイルに文字列を書き込みます。ファイルが存在しない場合は新規作成される。<br><br>

            <em>例：</em><br>
            <code>
            <span style="color: #999;">//--"sample.txt"に"Hello World!"を書き込む</span><br>
            file_put_contents("sample.txt", "Hello World!");<br>
            </code><br>

            <strong>出力例：</strong><br>
            "sample.txt"というテキストファイルに"Hello World!"と記入される<br><br>

            <hr>

            <em>追記モードで書き込む場合：</em><br>
            <code>
            <span style="color: #999;">//--FILE_APPENDというオプションをつけると追記モードになる。改行したいときは/nをつける必要あ</span><br>
            file_put_contents("sample.txt", "追加の内容", FILE_APPEND);<br>
            </code><br>

            <strong>出力例：</strong><br>
            "sample.txt"というテキストファイルに"追加の内容"が末尾に追記される
          `;
      }



      hintBox.innerHTML = content;
      hintBox.style.display = 'block';
      hintBox.dataset.current = type;
    }
  </script>
  <script>
    // localStorageにチェックボックスの状態を保存する関数
    function saveStatus(checkbox) {
      const id = checkbox.id;
      // チェックされているかを真偽値で保存
      localStorage.setItem(id, checkbox.checked);
      applyStyle(checkbox);
    }

    // localStorageからチェックボックスの状態を読み込み、スタイルを適用する関数
    function loadStatus() {
      const workersCheckboxes = document.querySelectorAll('#workers input[type="checkbox"]');
      workersCheckboxes.forEach(checkbox => {
        const id = checkbox.id;
        // localStorageから値を取得。文字列として保存されているので、'true' なら true に変換
        const isChecked = localStorage.getItem(id) === 'true';
        checkbox.checked = isChecked;
        applyStyle(checkbox);
      });

      // 質問の解決済みチェックボックスの状態をロードする
      const solvedCheckboxes = document.querySelectorAll('input[id^="solved_"]');
      solvedCheckboxes.forEach(checkbox => {
        const id = checkbox.id;
        const isChecked = localStorage.getItem(id) === 'true';
        checkbox.checked = isChecked;
      });
    }

    // スタイルを適用する関数
    function applyStyle(checkbox) {
      if (checkbox.checked) {
        checkbox.parentElement.style.fontWeight = 'bold';
        checkbox.parentElement.style.color = 'green';
      } else {
        checkbox.parentElement.style.fontWeight = 'normal';
        checkbox.parentElement.style.color = 'black';
      }
    }

    // ページ読み込み時に状態をロード
    window.onload = loadStatus;

    // 質問の解決済みチェックボックスの状態を保存する新しい関数
    function saveSolvedStatus(checkbox) {
      const id = checkbox.id; // 例: "solved_123"
      localStorage.setItem(id, checkbox.checked);
      // 質問の解決済みチェックボックスにはスタイル変更は適用しないので、applyStyleは呼び出さない
      console.log(`質問ID ${id.replace('solved_', '')} の解決済み状態が ${checkbox.checked} に保存されました。`);
    }
  </script>
</body>

</html>