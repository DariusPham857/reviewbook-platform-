"""Local preview for this diagram; not a native diagrams.net export."""
from pathlib import Path
import re
import xml.etree.ElementTree as ET
from PIL import Image, ImageDraw, ImageFont

path = Path(__file__).with_name('bookblog-use-case.drawio')
cells = {c.get('id'): c for c in ET.parse(path).findall('.//mxCell')}
image = Image.new('RGB', (1800, 1500), 'white')
draw = ImageDraw.Draw(image)
scale = 1.5

def style(cell):
    return dict(item.split('=', 1) for item in cell.get('style', '').split(';') if '=' in item)

def box(cell):
    geometry = cell.find('mxGeometry')
    x, y, w, h = [float(geometry.get(key, 0)) for key in ('x', 'y', 'width', 'height')]
    parent = cell.get('parent')
    if parent not in ('0', '1', None):
        px, py, _, _ = box(cells[parent])
        x, y = x + px, y + py
    return x, y, w, h

def line(points, width=2):
    draw.line([(round(x * scale), round(y * scale)) for x, y in points], fill='#666666', width=width)

x, y, w, h = box(cells['system'])
draw.rectangle((x*scale, y*scale, (x+w)*scale, (y+h)*scale), outline='#6c8ebf', width=3)
for cell in cells.values():
    if cell.get('edge') != '1':
        continue
    ax, ay, aw, ah = box(cells[cell.get('source')])
    bx, by, bw, bh = box(cells[cell.get('target')])
    s = style(cell)
    line([(ax+aw*float(s['exitX']), ay+ah*float(s['exitY'])), (bx+bw*float(s['entryX']), by+bh*float(s['entryY']))])

for cell in cells.values():
    if cell.get('vertex') != '1':
        continue
    s = style(cell)
    x, y, w, h = box(cell)
    if s.get('shape') == 'umlActor':
        cx, radius = x+w/2, w/4
        draw.ellipse(((cx-radius)*scale, y*scale, (cx+radius)*scale, (y+2*radius)*scale), fill='white', outline='#666666', width=3)
        line([(cx, y+2*radius), (cx, y+h*.68)], 3)
        line([(x, y+h*.4), (x+w, y+h*.4)], 3)
        line([(x, y+h), (cx, y+h*.68), (x+w, y+h)], 3)
    elif 'ellipse;' in cell.get('style', ''):
        draw.ellipse((x*scale, y*scale, (x+w)*scale, (y+h)*scale), fill='#dae8fc', outline='#6c8ebf', width=3)
    lines = re.sub(r'<br\s*/?>', '\n', cell.get('value', '')).splitlines()
    size = int(float(s.get('fontSize', 18))*scale)
    font = ImageFont.truetype('C:/Windows/Fonts/' + ('arialbd.ttf' if s.get('fontStyle') == '1' else 'arial.ttf'), size)
    top = y*scale + (h*scale-len(lines)*size*1.25)/2
    if cell.get('id') == 'system':
        top = (y+15)*scale
    if s.get('shape') == 'umlActor':
        top = (y+h+8)*scale
    for i, text in enumerate(lines):
        bounds = draw.textbbox((0, 0), text, font=font)
        draw.text((x*scale+(w*scale-bounds[2]+bounds[0])/2, top+i*size*1.25), text, font=font, fill=s.get('fontColor', '#243247'))

image.save(path.with_suffix('.png'))
