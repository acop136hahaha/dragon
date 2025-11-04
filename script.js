 $(document).ready(function () {

            let g = 2.2;
            let fspeed = 30;
            let speed = 0;
            let y = 620;
            let isjumping = false;
            let firstStart = true; // 是否已啟動過遊戲
            let alive = false;
            let iswalking = false;
            let canreset = false;
            let walkinterval = null;
            let jumpinterval = null;
            let pointinterval =null;
            let point = 0;  //進行計算的分數
            let spoint=0;   //暫存判斷長度用
            let ppoint=""; //顯示
            let mpoint=0; //最大

         


            // 空白鍵按下後判斷是開始還是跳躍
            document.addEventListener('keydown', function (e) {
                if (e.code === 'Space') {
                    if (!alive && firstStart) {
                        // 第一次啟動
                        firstStart = false;
                        alive = true;
                        $("#start").hide();
                        moveXin();
                        walk();
                        gravity();
                        cpoint();
                        setTimeout(jump, 50);

                    } else if (!alive && !firstStart) {
                        // 復活重來
                        if (canreset) {
                            resetGame();
                            canreset = false;
                        }
                    } else if (alive) {
                        // 正常跳躍
                        jump();

                    }
                }
            });

            // 重力
            function gravity() {
                jumpinterval = setInterval(function () {
                    if (isjumping === true && alive) {
                        speed = speed - g;
                        y += speed;

                        if (y <= 620) {
                            y = 620;
                            isjumping = false;
                            speed = 0;
                        }

                        $("#dragon").css("bottom", y + "px");
                    }
                }, 30);
            }

            //跳躍瞬間
            function jump() {
                if (isjumping == false && alive) {

                    isjumping = true;
                    speed = fspeed;
                    let src = document.getElementById('dragon').src;
                    document.getElementById('dragon').src = "dg.png";

                }

            }



            //小恐龍走路
            function walk() {


                if (!alive || iswalking) return;
                iswalking = true;
                walkinterval = setInterval(function () {
                    let src = document.getElementById('dragon').src;
                    if (!isjumping) {
                        if (src.endsWith("dg.png")) {
                            document.getElementById('dragon').src = "walk1.png";
                        } else if (src.endsWith("walk1.png")) {
                            document.getElementById('dragon').src = "walk2.png";
                        } else if (src.endsWith("walk2.png")) {
                            document.getElementById('dragon').src = "walk1.png";
                        }
                    }



                }, 100)
            }



            // 仙人掌動畫
            function moveXin() {
                if (!alive) return;

                $("#xin").show();
                $("#xin").css({
                    bottom: "620px",
                    left: "1450px"
                });

                $("#xin").animate({ left: "-=1200px" }, 1800, "linear", function () {
                    if (alive) moveXin(); // 只有 alive 為 true 才會繼續循環
                });
            }


             function cpoint() {


                pointinterval=setInterval(function () {
                    point += 1;
                    spoint=point.toString();
                    ppoint="";

                    for (i = 1; i <=5-spoint.length; i++) {
                        ppoint+="0";
                    }
                    ppoint+=spoint;
                     document.getElementById('point').innerText = ppoint;
                }
                    , 100)
            }


            // 碰撞判定
            function Colliding($div1, $div2) {
                const d1_offset = $div1.offset();
                const d2_offset = $div2.offset();

                const d1 = {
                    left: d1_offset.left+10,
                    top: d1_offset.top+10,
                    right: d1_offset.left + $div1.outerWidth()-10,
                    bottom: d1_offset.top + $div1.outerHeight()-10
                };

                const d2 = {
                    left: d2_offset.left,
                    top: d2_offset.top,
                    right: d2_offset.left + $div2.outerWidth(),
                    bottom: d2_offset.top + $div2.outerHeight()
                };

                return !(d1.right < d2.left ||
                    d1.left > d2.right ||
                    d1.bottom < d2.top ||
                    d1.top > d2.bottom);
            }

            function resetGame() {
                // 重設變數
                alive = true;
                iswalking = false;
                isjumping = false;
                speed = 0;
                y = 620;
                $("#gg").hide();
                $("#reset").hide();
                // 重設龍的位置與圖片
                $("#dragon").css("bottom", y + "px");
                document.getElementById('dragon').src = "dg.png";
                point=0;
                // 重設仙人掌
                $("#xin").stop(true, false).hide(); // 停止並隱藏
                moveXin(); // 重新移動
                walk();    // 重新行走
                gravity();
                cpoint();


            }

            // 持續檢查碰撞
            setInterval(function () {
                if (alive && Colliding($("#dragon"), $("#xin"))) {
                    alive = false;
                    $("#xin").stop(true, false); // 停止心的動畫
                    clearInterval(walkinterval);
                    clearInterval(jumpinterval);
                    clearInterval(pointinterval);
                    iswalking = false;
                    isjumping = false;
                    $("#gg").show();
                    $("#reset").show();
                    let src = document.getElementById('dragon').src;
                    document.getElementById('dragon').src = "die.png";
                    maxpoint();
                    setTimeout(function () { canreset = true; }, 1500);


                }
            }, 20);

            function maxpoint(){
                if(point>mpoint){
                    mpoint=point;
                    $("#mpoint").html(ppoint);
                    
                }
            }

           


            $("#reset").click(resetGame);
            



        }); 
 