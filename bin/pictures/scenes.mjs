/**
 * What is in the placeholder pictures, for render.mjs. A scene is its size, GLSL that puts
 * the things, the light and the camera in place, and the artwork that is printed on them.
 * `lset` is 0 for the scene by day and 1 for the one by evening.
 */
const wide = [ 1600, 900 ],
	land = [ 1200, 900 ],
	port = [ 960, 1200 ];
const f = ( n ) => n.toFixed( 4 );
const cam = ( ro, ta, fl, ap = 0.03, roll = 0 ) => {
	const fd = Math.hypot( ...ro.map( ( v, i ) => v - ta[ i ] ) );
	return `void cam(out vec3 ro,out vec3 ta,out float fl,out float ap,out float fd,out float roll){ro=vec3(${ ro.map( f ) });ta=vec3(${ ta.map( f ) });fl=${ f( fl ) };ap=${ f( ap ) };fd=${ f( fd ) };roll=${ f( roll ) };}`;
};
const ink =
	'float ink(sampler2D t,vec2 uv){ return pow(textureLod(t,clamp(uv,.002,.998),0.).r,2.2)*.86+.022; }';
// A sheet or a slab on the table: q is the place on it, h half its size.
const local = ( c, a ) =>
	`(rot(${ f( a ) })*(p.xz-vec2(${ f( c[ 0 ] ) },${ f( c[ 1 ] ) })))`;
const slab = ( c, a, h, y0, y1, r = 0.004, cr = 0.004 ) =>
	`ext(rbox2(${ local( c, a ) },vec2(${ f( h[ 0 ] ) },${ f( h[ 1 ] ) }),${ f( cr ) }),abs(p.y-${ f( ( y0 + y1 ) / 2 ) })-${ f( ( y1 - y0 ) / 2 ) },${ f( r ) })`;
const uv = ( c, a, h ) =>
	`(vec2(1.,-1.)*${ local( c, a ) }/vec2(${ f( h[ 0 ] * 2 ) },${ f( h[ 1 ] * 2 ) })+.5)`;
const table = ( parts, a, o = {} ) => `
${ ink }
float D(vec3 p,int i){ ${ parts.map( ( x, i ) => `if(i==${ i }) return ${ x.d };` ).join( ' ' ) } return 1e9; }
float map(vec3 p){ float d=p.y; for(int i=0;i<${ parts.length };i++) d=min(d,D(p,i)); return d; }
Mat mat(vec3 p,vec3 n){ float b=p.y; Mat m=Mat(${ f( a ) },0.,1.); ${ parts.map( ( x, i ) => `{ float d=D(p,${ i }); if(d<b){ b=d; m=Mat(${ x.m },${ f( x.f0 ?? 0.02 ) },${ f( x.r ?? 0.6 ) }); } }` ).join( ' ' ) } return m; }
Light light(int i){ if(lset==0) return aim(vec3(${ ( o.day || [ -5.2, 5.6, -2.4 ] ).map( f ) }),vec3(0),${ f( o.s || 1.2 ) },${ f( o.s || 1.2 ) },${ f( o.e || 22 ) }); return aim(vec3(${ ( o.night || [ -5.2, 3.2, -2.8 ] ).map( f ) }),vec3(0),.9,.9,${ f( o.en || 17 ) }); }
float env(vec3 d){ return lset==0?${ f( o.env || 0.42 ) }:.012; }`;
const lamp = `Light light(int i){ if(lset==0) return aim(vec3(-5.4,5.4,3.4),vec3(0,.6,0),1.5,1.5,14.); return aim(vec3(-5.4,3.6,-1.2),vec3(0,.6,0),1.,1.,15.); }
float env(vec3 d){ return lset==0?.4+.2*d.y:.012; }`;
// Parts: a list of [sdf, albedo, reflectance, roughness]. The floor sweeps up into the wall.
const scene = ( parts, back = -2.6, floor = 0.82 ) => `
float D(vec3 p,int i){ ${ parts.map( ( [ d ], i ) => `if(i==${ i }) return ${ d };` ).join( ' ' ) } return 1e9; }
float map(vec3 p){ float d=sweep(p,${ back.toFixed( 2 ) },1.4); for(int i=0;i<${ parts.length };i++) d=min(d,D(p,i)); return d; }
Mat mat(vec3 p,vec3 n){ float b=sweep(p,${ back.toFixed( 2 ) },1.4); Mat m=Mat(${ floor.toFixed( 2 ) },0.,1.); ${ parts.map( ( [ , a, f0, r ], i ) => `{ float d=D(p,${ i }); if(d<b){ b=d; m=Mat(${ a.toFixed( 3 ) },${ f0.toFixed( 3 ) },${ r.toFixed( 3 ) }); } }` ).join( ' ' ) } return m; }
${ lamp }`;
const ramp = ( t ) => 0.03 + 0.83 * Math.pow( t, 1.7 );
export const scenes = {
	discs: {
		size: land,
		glsl:
			scene(
				[ 0, 1, 2, 3, 4, 5, 6 ].map( ( i ) => [
					`(rot(-.42)*vec2(length((p-vec3(${ ( -1.5 + i * 0.42 ).toFixed( 3 ) },.8,${ ( 0.25 - i * 0.09 ).toFixed( 3 ) })).yz),0.)).x*0.+ext(length((vec3((rot(.35)*(p.xz-vec2(${ ( -1.35 + i * 0.44 ).toFixed( 3 ) },${ ( 0.1 ).toFixed( 3 ) }))),p.y-.8)).yz)-.8,abs((rot(.35)*(p.xz-vec2(${ ( -1.35 + i * 0.44 ).toFixed( 3 ) },.1))).x)-.05,.01)`,
					ramp( i / 6 ),
					0.03,
					0.5,
				] )
			) + cam( [ 1.6, 2.1, 7.4 ], [ 0.05, 0.78, 0 ], 4.8 ),
	},
	stationery: {
		size: wide,
		glsl: ( () => {
			const A = 0.3,
				at = ( x, z ) => {
					const c = Math.cos( A ),
						s = Math.sin( A );
					return [ x * c - z * s, x * s + z * c ];
				};
			const F = at( -1.62, 0.1 ),
				L = at( 0.78, -0.12 ),
				C1 = at( 2.5, -1.1 ),
				C2 = at( 2.5, -0.3 ),
				E = at( 3.2, 0.88 );
			return (
				table(
					[
						{
							d: slab(
								F,
								A,
								[ 1.12, 1.55 ],
								0,
								0.045,
								0.006,
								0.02
							),
							m: `n.y>.5?ink(t0,${ uv( F, A, [ 1.12, 1.55 ] ) }):.03`,
							r: 0.5,
							f0: 0.03,
						},
						{
							d: slab( L, A, [ 1.05, 1.485 ], 0, 0.012, 0.002 ),
							m: `n.y>.5?ink(t1,${ uv( L, A, [ 1.05, 1.485 ] ) }):.86`,
						},
						{
							d: slab( C1, A, [ 0.47, 0.29 ], 0, 0.12, 0.003 ),
							m: `n.y>.5?ink(t2,${ uv( C1, A, [ 0.47, 0.29 ] ) }*vec2(1.,.5)+vec2(0.,.5)):.8`,
						},
						{
							d: slab( C2, A, [ 0.47, 0.29 ], 0, 0.05, 0.003 ),
							m: `n.y>.5?ink(t2,${ uv( C2, A, [ 0.47, 0.29 ] ) }*vec2(1.,.5)):.8`,
						},
						{
							d: slab( E, A, [ 1.18, 0.6 ], 0, 0.02, 0.004 ),
							m: `n.y>.5?ink(t3,${ uv( E, A, [ 1.18, 0.6 ] ) }):.86`,
						},
					],
					0.5,
					{ e: 25 }
				) + cam( [ 0.55, 7.6, 4.2 ], [ 0.66, 0, 0.0 ], 5.75, 0.03 )
			);
		} )(),
		art: [
			( mk ) => {
				const [ x, c ] = mk( 1120, 1550 );
				x.fillStyle = '#161616';
				x.fillRect( 0, 0, 1120, 1550 );
				x.fillStyle = '#fff';
				x.beginPath();
				x.moveTo( 170, 330 );
				x.lineTo( 950, 330 );
				x.lineTo( 770, 1220 );
				x.lineTo( 350, 1220 );
				x.closePath();
				x.fill();
				x.fillStyle = '#161616';
				x.beginPath();
				x.moveTo( 420, 540 );
				x.lineTo( 700, 540 );
				x.lineTo( 620, 1010 );
				x.lineTo( 500, 1010 );
				x.closePath();
				x.fill();
				return c;
			},
			( mk ) => {
				const [ x, c ] = mk( 1050, 1485 );
				x.fillStyle = '#fdfdfd';
				x.fillRect( 0, 0, 1050, 1485 );
				x.fillStyle = '#111';
				x.font = '700 62px Geist';
				x.letterSpacing = '-2.5px';
				x.fillText( 'Keystone', 90, 150 );
				x.letterSpacing = '0px';
				x.font = '400 21px Geist';
				x.fillStyle = '#555';
				[ '14 Mill Lane', 'Marlow Falls' ].forEach( ( t, i ) =>
					x.fillText( t, 760, 122 + i * 30 )
				);
				x.fillStyle = '#222';
				x.font = '400 25px Geist';
				const L = [
					'Dear June,',
					'',
					'Thank you for coming by on Tuesday. We walked through the',
					'plans again and we like the second one better too. It keeps',
					'the old wall, and it gives you the window you asked for.',
					'',
					'The price is on the next page. It holds until the end of June,',
					'and it does not change unless you change the plan.',
					'',
					'Tell us if you would like to see the samples first. We are',
					'around all week, and there is coffee.',
				];
				L.forEach( ( t, i ) => x.fillText( t, 90, 420 + i * 40 ) );
				x.fillText( 'Dana Okafor', 90, 960 );
				x.fillStyle = '#111';
				x.beginPath();
				x.moveTo( 90, 1330 );
				x.lineTo( 166, 1330 );
				x.lineTo( 148, 1416 );
				x.lineTo( 108, 1416 );
				x.fill();
				return c;
			},
			( mk ) => {
				const [ x, c ] = mk( 940, 1160 );
				x.fillStyle = '#fdfdfd';
				x.fillRect( 0, 0, 940, 580 );
				x.fillStyle = '#161616';
				x.fillRect( 0, 580, 940, 580 );
				x.fillStyle = '#111';
				x.font = '600 56px Geist';
				x.letterSpacing = '-1.5px';
				x.fillText( 'Dana Okafor', 70, 120 );
				x.letterSpacing = '0px';
				x.fillStyle = '#666';
				x.font = '400 36px Geist';
				x.fillText( 'Plans and prices', 70, 176 );
				x.fillText( '14 Mill Lane, Marlow Falls', 70, 510 );
				x.fillStyle = '#fff';
				x.font = '700 130px Geist';
				x.letterSpacing = '-6px';
				x.fillText( 'Keystone', 66, 1080 );
				return c;
			},
			( mk ) => {
				const [ x, c ] = mk( 1180, 600 );
				x.fillStyle = '#fdfdfd';
				x.fillRect( 0, 0, 1180, 600 );
				x.fillStyle = '#111';
				x.font = '700 48px Geist';
				x.letterSpacing = '-2px';
				x.fillText( 'Keystone', 60, 100 );
				return c;
			},
		],
	},
	book: {
		size: land,
		glsl: ( () => {
			const A = -0.42,
				h = [ 0.86, 1.2 ];
			const B = [ 0.05, -0.05 ],
				A2 = 0.16,
				B2 = [ 0.02, -0.02 ];
			const book = ( c, a, y ) => [
				{
					d: slab( c, a, h, y, y + 0.028, 0.005, 0.012 ),
					m: '.03',
					r: 0.5,
					f0: 0.03,
				},
				{
					d: slab(
						[ c[ 0 ], c[ 1 ] ],
						a,
						[ h[ 0 ] - 0.035, h[ 1 ] - 0.035 ],
						y + 0.02,
						y + 0.24,
						0.004
					),
					m: '.84-.10*step(.5,fract(p.y*190.))',
				},
				{
					d: slab( c, a, h, y + 0.232, y + 0.26, 0.005, 0.012 ),
					m: `n.y>.5?ink(t0,${ uv( c, a, h ) }):.03`,
					r: 0.45,
					f0: 0.035,
				},
				{
					d: `max(${ slab( c, a, h, y, y + 0.26, 0.02, 0.02 ) },${ local( c, a ) }.x+${ f( h[ 0 ] - 0.03 ) })`,
					m: `ink(t1,vec2(.5+${ local( c, a ) }.y/${ f( h[ 1 ] * 2 ) },(p.y-${ f( y ) })/.26))`,
					r: 0.45,
					f0: 0.035,
				},
			];
			return (
				table( [ ...book( B2, A2, 0 ), ...book( B, A, 0.262 ) ], 0.72, {
					e: 21,
					day: [ -4.6, 5.4, -3.6 ],
					night: [ -5, 3, -2.6 ],
				} ) + cam( [ -3.3, 5, 5.2 ], [ -0.1, 0.2, 0.08 ], 4.9, 0.05 )
			);
		} )(),
		art: [
			( mk ) => {
				const [ x, c ] = mk( 1032, 1440 );
				x.fillStyle = '#141414';
				x.fillRect( 0, 0, 1032, 1440 );
				x.fillStyle = '#fff';
				x.font = '700 248px Geist';
				x.letterSpacing = '-14px';
				x.fillText( 'Small', 60, 290 );
				x.fillText( 'Rooms', 60, 510 );
				x.fillStyle = '#fff';
				x.fillRect( 74, 700, 884, 420 );
				x.fillStyle = '#141414';
				x.fillRect( 560, 840, 398, 280 );
				x.fillStyle = '#bdbdbd';
				x.letterSpacing = '0px';
				x.font = '500 46px Geist';
				x.fillText( 'Dana Okafor', 74, 1330 );
				return c;
			},
			( mk ) => {
				const [ x, c ] = mk( 1400, 152 );
				x.fillStyle = '#141414';
				x.fillRect( 0, 0, 1400, 152 );
				x.fillStyle = '#fff';
				x.font = '700 84px Geist';
				x.letterSpacing = '-3px';
				x.fillText( 'Small Rooms', 70, 106 );
				x.letterSpacing = '0px';
				x.font = '500 50px Geist';
				x.fillStyle = '#bbb';
				x.fillText( 'Dana Okafor', 1040, 96 );
				return c;
			},
		],
	},
	poster: {
		size: port,
		glsl:
			`
${ ink }
const vec2 S=vec2(1.5,2.1);
float hh(vec2 q){ return .02+.035*smoothstep(-1.2,-2.1,q.y)+.02*smoothstep(1.,1.5,abs(q.x))*smoothstep(0.,-2.,q.y); }
float map(vec3 p){ vec2 q=p.xy; return min(p.z,max(abs(p.z-hh(q))-.004,box2(q,S))); }
Mat mat(vec3 p,vec3 n){ if(box2(p.xy,S)<.001&&p.z>.012) return Mat(ink(t0,p.xy/(S*2.)+.5),.02,.6); return Mat(.66,0.,1.); }
vec3 bump(vec3 p,vec3 n){ if(p.z>.012) return n; vec2 q=p.xy; float e=.004; float a=fbm(q*9.); return normalize(n-vec3(fbm((q+vec2(e,0))*9.)-a,fbm((q+vec2(0,e))*9.)-a,0)/e*.002); }
Light light(int i){ vec3 D=normalize(vec3(-1.15,.72,1.)); vec3 u=normalize(cross(vec3(0,1,0),-D)); vec3 v=cross(-D,u); return Light(D*30.,u*.5,v*.5,lset==0?760.:560.); }
float gobo(vec3 p,vec3 w,int i){ float t=(3.-p.z)/w.z; if(t<0.) return 0.; vec2 q=(p+w*t).xy-vec2(-3.7,2.35); if(abs(q.x)>1.35||abs(q.y)>2.2) return 0.; return min(abs(q.x),abs(q.y-.4))<.045?0.:1.; }
float env(vec3 d){ return lset==0?.4:.02; }` +
			cam( [ 0.9, -0.35, 9 ], [ 0.12, 0.02, 0 ], 4.05, 0 ),
		art: [
			( mk ) => {
				const [ x, c ] = mk( 1500, 2100 );
				x.fillStyle = '#f6f6f6';
				x.fillRect( 0, 0, 1500, 2100 );
				x.fillStyle = '#111';
				x.font = '700 1180px Geist';
				x.letterSpacing = '-90px';
				x.fillText( '19', 40, 1290 );
				x.letterSpacing = '-7px';
				x.font = '700 210px Geist';
				x.fillText( 'Open', 84, 1700 );
				x.fillText( 'Days', 84, 1890 );
				x.letterSpacing = '0px';
				x.font = '500 46px Geist';
				x.fillText( 'March 12 to 19', 90, 140 );
				x.fillText( 'Millworks', 900, 140 );
				x.fillText( '10 AM to 4 PM', 900, 1700 );
				x.fillText( 'Come in, look around,', 900, 1828 );
				x.fillText( 'ask anything.', 900, 1888 );
				return c;
			},
		],
	},
	boxes: {
		size: land,
		glsl:
			`
${ ink }
vec3 A(vec3 p){ p-=vec3(-.42,.98,0.); p.xz=rot(.5)*p.xz; return p; }
vec3 B(vec3 p){ p-=vec3(1.02,.42,.5); p.xz=rot(.18)*p.xz; return p; }
float map(vec3 p){ return min(sweep(p,-2.8,1.4),min(box(A(p),vec3(.62,.98,.4),.008),box(B(p),vec3(.56,.42,.4),.008))); }
Mat mat(vec3 p,vec3 n){ vec3 a=A(p),b=B(p); float da=box(a,vec3(.62,.98,.4),.008),db=box(b,vec3(.56,.42,.4),.008); if(min(da,db)>sweep(p,-2.8,1.4)) return Mat(.74,0.,1.);
 if(da<db){ if(a.z>.398) return Mat(ink(t0,a.xy/vec2(1.24,1.96)+.5),.03,.5); if(abs(a.x)>.618) return Mat(ink(t1,vec2(-sign(a.x)*a.z/.8+.5,a.y/1.96+.5)),.03,.5); return Mat(.86,.03,.5); }
 if(b.z>.398) return Mat(ink(t2,b.xy/vec2(1.12,.84)+.5),.03,.45); return Mat(.03,.03,.45); }
Light light(int i){ if(lset==0) return aim(vec3(-5.,5.4,3.6),vec3(0,.6,0),1.4,1.4,16.); return aim(vec3(-5.4,3.8,-.4),vec3(0,.6,0),1.,1.,17.); }
float env(vec3 d){ return lset==0?.38+.2*d.y:.012; }` +
			cam( [ 0.2, 2.3, 7.6 ], [ 0.12, 0.9, 0 ], 4.6, 0.04 ),
		art: [
			( mk ) => {
				const [ x, c ] = mk( 1240, 1960 );
				x.fillStyle = '#fafafa';
				x.fillRect( 0, 0, 1240, 1960 );
				x.fillStyle = '#111';
				x.font = '700 1000px Geist';
				x.letterSpacing = '-40px';
				x.fillText( '4', 560, 1060 );
				x.font = '700 168px Geist';
				x.letterSpacing = '-8px';
				x.fillText( 'Crosswire', 70, 1560 );
				x.letterSpacing = '0px';
				x.font = '400 58px Geist';
				x.fillText( 'Lamp cord, black', 78, 1700 );
				x.fillText( '4 meters', 78, 1780 );
				x.font = '500 58px Geist';
				x.fillText( 'No.', 78, 150 );
				return c;
			},
			( mk ) => {
				const [ x, c ] = mk( 800, 1960 );
				x.fillStyle = '#fafafa';
				x.fillRect( 0, 0, 800, 1960 );
				x.fillStyle = '#111';
				x.font = '400 44px Geist';
				[ 'For one lamp.', 'Cut to length', 'with scissors.' ].forEach(
					( t, i ) => x.fillText( t, 80, 1660 + i * 62 )
				);
				return c;
			},
			( mk ) => {
				const [ x, c ] = mk( 1120, 840 );
				x.fillStyle = '#141414';
				x.fillRect( 0, 0, 1120, 840 );
				x.fillStyle = '#fff';
				x.font = '700 440px Geist';
				x.letterSpacing = '-20px';
				x.fillText( '2', 50, 410 );
				x.font = '700 124px Geist';
				x.letterSpacing = '-6px';
				x.fillText( 'Crosswire', 60, 660 );
				x.font = '400 46px Geist';
				x.letterSpacing = '0px';
				x.fillStyle = '#bbb';
				x.fillText( 'Wall plug, black', 66, 752 );
				return c;
			},
		],
	},
	screen: {
		size: land,
		glsl: ( () => {
			const c = [ 0, 0 ],
				A = -0.32,
				h = [ 1.62, 1.14 ],
				hs = [ 1.55, 1.07 ];
			return (
				table(
					[
						{
							d: slab( c, A, h, 0, 0.075, 0.02, 0.12 ),
							m: `n.y>.5?(rbox2(${ local( c, A ) },vec2(${ hs.map( f ) }),.055)<0.?ink(t0,${ uv( c, A, hs ) }):.02):.5`,
							r: 0.12,
							f0: 0.03,
						},
					],
					0.62,
					{ e: 22, env: 0.42, day: [ -4.8, 5.6, -3 ], en: 14 }
				) +
				`
float glow(vec3 p,vec3 n){ if(lset==0||n.y<.5||p.y<.06||rbox2(${ local( c, A ) },vec2(${ hs.map( f ) }),.055)>0.) return 0.; return ink(t0,${ uv( c, A, hs ) })*.42; }` +
				cam( [ -0.9, 5.6, 4.6 ], [ 0.22, 0, 0.02 ], 4.75, 0.03 )
			);
		} )(),
		art: [
			( mk ) => {
				const [ x, c ] = mk( 1860, 1284 );
				x.fillStyle = '#fff';
				x.fillRect( 0, 0, 1860, 1284 );
				const line = ( a, b, w, h ) => {
					x.fillStyle = '#e6e6e6';
					x.fillRect( a, b, w, h );
				};
				line( 400, 0, 2, 1284 );
				x.fillStyle = '#fafafa';
				x.fillRect( 0, 0, 400, 1284 );
				line( 400, 0, 2, 1284 );
				const T = ( t, a, b, s, w = 400, k = '#111' ) => {
					x.font = w + ' ' + s + 'px Geist';
					x.fillStyle = k;
					x.fillText( t, a, b );
				};
				T( 'Fernhill', 56, 96, 38, 700 );
				x.fillStyle = '#ececec';
				x.beginPath();
				x.roundRect( 32, 150, 336, 68, 14 );
				x.fill();
				[ 'Today', 'Visits', 'Plans', 'People', 'Bills' ].forEach(
					( t, i ) =>
						T(
							t,
							60,
							196 + i * 78,
							30,
							i ? 400 : 600,
							i ? '#666' : '#111'
						)
				);
				x.letterSpacing = '-2px';
				T( 'Today', 470, 132, 72, 700 );
				x.letterSpacing = '0px';
				T(
					'Four visits, two of them before lunch',
					470,
					186,
					30,
					400,
					'#777'
				);
				x.fillStyle = '#111';
				x.beginPath();
				x.roundRect( 1560, 72, 240, 76, 16 );
				x.fill();
				T( 'New visit', 1614, 121, 30, 500, '#fff' );
				[
					[ '9:00', 'Roof on Mill Lane', 'Dana', 'Done' ],
					[ '11:30', 'Kitchen, second look', 'June', 'Done' ],
					[ '2:00', 'A stair that creaks', 'Dana', 'Next' ],
					[ '4:15', 'Plans for the library', 'June', 'Later' ],
				].forEach( ( r, i ) => {
					const y = 260 + i * 150;
					x.strokeStyle = '#dedede';
					x.lineWidth = 2;
					x.fillStyle = i === 2 ? '#111' : '#fff';
					x.beginPath();
					x.roundRect( 470, y, 1330, 126, 20 );
					x.fill();
					x.stroke();
					const k = i === 2 ? '#fff' : '#111',
						s = i === 2 ? '#aaa' : '#777';
					T( r[ 0 ], 510, y + 76, 36, 600, k );
					T( r[ 1 ], 700, y + 76, 36, 500, k );
					T( r[ 2 ], 1330, y + 76, 30, 400, s );
					T( r[ 3 ], 1650, y + 76, 30, 400, s );
				} );
				T( 'This week', 470, 950, 36, 600 );
				[ 0.45, 0.8, 0.6, 1, 0.7, 0.25, 0.15 ].forEach( ( v, i ) => {
					x.fillStyle = i === 3 ? '#111' : '#d9d9d9';
					x.beginPath();
					x.roundRect(
						470 + i * 192,
						1230 - v * 220,
						176,
						v * 220,
						[ 12, 12, 0, 0 ]
					);
					x.fill();
				} );
				return c;
			},
		],
	},
	magazine: {
		size: land,
		glsl:
			`
${ ink }
vec2 Q(vec3 p){ return rot(.3)*(p.xz-vec2(.12,.0)); }
const vec2 S=vec2(1.95,1.3);
float hh(float x){ x=abs(x); float a=.17*(1.-exp(-x*9.))*exp(-x*1.15)+.05*exp(-x*.4); return a; }
float map(vec3 p){ vec2 q=Q(p); float h=hh(q.x); float d=max(abs(p.y-h*.5)-h*.5,box2(q,S))*.62; return min(p.y,d); }
Mat mat(vec3 p,vec3 n){ vec2 q=Q(p); if(p.y>.006&&box2(q,S)<.002){ if(box2(q,S)>-.004) return Mat(.8-.2*step(.5,fract(p.y*150.)),0.,1.); vec2 u=vec2(1.,-1.)*q/(2.*S)+.5; return Mat(ink(t0,u),.025,.5); } return Mat(.34,0.,1.); }
Light light(int i){ if(lset==0) return aim(vec3(-5.4,4.8,-2.6),vec3(0),1.1,1.1,25.); return aim(vec3(-5.4,3.,-2.8),vec3(0),.9,.9,18.); }
float env(vec3 d){ return lset==0?.42:.012; }` +
			cam( [ 0.4, 5.8, 4.6 ], [ 0.22, 0, 0.08 ], 4.9, 0.03 ),
		art: [
			( mk, pic ) => {
				const [ x, c ] = mk( 2340, 1560 );
				x.fillStyle = '#fbfbfb';
				x.fillRect( 0, 0, 2340, 1560 );
				x.fillStyle = '#161616';
				x.fillRect( 0, 0, 1170, 1560 );
				x.fillStyle = '#fff';
				x.font = '700 330px Geist';
				x.letterSpacing = '-18px';
				x.fillText( 'Built', 80, 1150 );
				x.fillText( 'to last', 80, 1450 );
				x.letterSpacing = '0px';
				x.font = '500 36px Geist';
				x.fillText( 'Hale & Sons', 90, 130 );
				x.fillStyle = '#111';
				x.font = '600 74px Geist';
				x.letterSpacing = '-3px';
				[ 'Wood moves.', 'We plan for it.' ].forEach( ( t, i ) =>
					x.fillText( t, 1270, 210 + i * 84 )
				);
				x.letterSpacing = '0px';
				x.font = '400 29px Geist';
				x.fillStyle = '#333';
				const a = [
						'A door that fits in March',
						'sticks in August. So we',
						'leave a gap where nobody',
						'looks, and we come back',
						'after the first summer.',
						'',
						'Most of what we make is',
						'oak or ash. Both are kind',
						'to live with, and both can',
						'be mended by whoever',
						'comes after us.',
					],
					b = [
						'The oldest chair in the',
						'shop is from 1961. It has',
						'had three seats and two',
						'coats of oil, and people',
						'still ask what it costs.',
						'',
						'We tell them the truth.',
						'It is not for sale, but',
						'we can make another one,',
						'and it will take about',
						'six weeks.',
					];
				a.forEach( ( t, i ) => x.fillText( t, 1270, 440 + i * 46 ) );
				b.forEach( ( t, i ) => x.fillText( t, 1770, 440 + i * 46 ) );
				x.drawImage(
					pic,
					0,
					pic.height * 0.16,
					pic.width,
					( pic.width * 39 ) / 94,
					1270,
					1030,
					940,
					390
				);
				x.fillStyle = '#111';
				x.font = '500 28px Geist';
				x.fillText( '12', 2176, 1500 );
				return c;
			},
		],
	},
};
