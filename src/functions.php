<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function field(array $source, string $key): string { $v=$source[$key] ?? ''; return is_string($v) ? trim($v) : ''; }
function employee(array $row): array { return ['id'=>(int)$row[0], 'name'=>$row[1], 'department'=>$row[2], 'experience'=>(int)$row[3], 'email'=>$row[4]]; }
function loadEmployees(string $path): array { $f=fopen($path,'r'); fgetcsv($f,0,';','"',''); $rows=[]; while (($row=fgetcsv($f,0,';','"',''))!==false) { $rows[]=employee($row); } fclose($f); return $rows; }
function validateInput(array $v, array $departments): array { $errors=[]; if ($v['name']==='' || preg_match('/^.{2,80}$/us',$v['name'])!==1) $errors[]='Имя: от 2 до 80 символов'; if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $errors[]='Некорректный email'; if (!in_array($v['department'],$departments,true)) $errors[]='Выберите отдел'; if (filter_var($v['experience'],FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>60]])===false) $errors[]='Стаж: целое число от 0 до 60'; return $errors; }
