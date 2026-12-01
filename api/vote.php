<?php
    ob_start();
    require_once '../config.php';
    
    function countVotes(int $cid, int $uid) {
        global $db;
        $returns = ['votes' => 0, 'voted' => 0,];
        $q = 'SELECT SUM(v.val) AS tot, CASE WHEN u.id IS NOT NULL THEN 1 ELSE 0 END AS voted '
                . 'FROM votes v '
                . 'LEFT JOIN cracks c ON c.id = v.crack '
                . 'LEFT JOIN users u ON u.id = v.voter AND u.id = :uid '
                . 'WHERE c.id = :cid '
                . 'GROUP BY c.id';
        $stmt = $db->prepare($q);
        $stmt->execute([
            ':uid' => $uid,
            ':cid' => $cid,
        ]);
        if ($rw = $stmt->fetch(PDO::FETCH_ASSOC)){
            $returns['votes'] = $rw['tot'];
            $returns['voted'] = $rw['voted'];
        }
        return $returns;
    }
    
    function doVote(int $cid, int $uid, int $val) {
        global $db;
        $q = 'insert into votes (crack, voter, val) values(:c, :u, :v)';
        $s = $db->prepare($q);
        $s->execute(['c' => $cid, 'u' => $uid, 'v' => $val,]);
    }
    
    $result = ['errors' => [],];
    
    try {
        if(!empty($_SERVER['REQUEST_METHOD'])) {
            if('GET' === strtoupper($_SERVER['REQUEST_METHOD'])) {
                if(!empty($_REQUEST['cid'])) {
                    $v = countVotes(intval($_REQUEST['cid']), $_REQUEST['uid']);
                    $result['val'] = $v['votes'];
                    $result['voted'] = $v['voted'];
                } else {
                    $result['errors'][] = 'Not found';
                }
            } else if('POST' === strtoupper($_SERVER['REQUEST_METHOD'])) {
                $rawData = file_get_contents('php://input');
                $decoded = json_decode($rawData);
                doVote($decoded->cid, $decoded->uid, $decoded->val);
                $result['ok'] = 'ok';
            } else {
                $result['errors'][] = 'Invalid method';
            }
        } else {
            $result['errors'][] = 'Empty method';
        }
    } catch(Exception $e) {
        $result['errors'][] = $e->getMessage();
    }
    
    ob_end_clean();
    header('Content-Type:application/json');
    echo json_encode($result);
