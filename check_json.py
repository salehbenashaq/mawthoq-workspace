p = 'mawthoq-fullstack_users_authority_api/resources/openapi/mawthoq.json'
depth = 0
instr = False
esc = False
line = 1
for ch in open(p, encoding='utf-8').read():
    if ch == '\n':
        if 55 <= line <= 220:
            print(line, depth)
        line += 1
    if instr:
        if esc:
            esc = False
        elif ch == '\\':
            esc = True
        elif ch == '"':
            instr = False
    else:
        if ch == '"':
            instr = True
        elif ch == '{':
            depth += 1
        elif ch == '}':
            depth -= 1
print('final structural depth', depth, 'last line', line)
